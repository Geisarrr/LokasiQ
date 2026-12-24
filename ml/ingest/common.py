"""Fungsi bersama untuk seluruh skrip pengambilan data."""

from __future__ import annotations

import argparse
import csv
import hashlib
import json
import math
import os
import re
import signal
import sys
import time
from dataclasses import dataclass
from datetime import datetime, timedelta, timezone
from email.utils import parsedate_to_datetime
from pathlib import Path
from typing import Any, Callable, Iterable

import requests

ML_DIR = Path(__file__).resolve().parents[1]
DATA_DIR = ML_DIR / "data"
RAW_DIR = DATA_DIR / "raw"
FEATURE_DIR = DATA_DIR / "features"
STATE_DIR = RAW_DIR / "state"
DEFAULT_AREAS = DATA_DIR / "jabodetabek_areas.csv"

# Jakarta tidak memakai daylight saving, jadi offset tetap sudah cukup.
WIB = timezone(timedelta(hours=7), "WIB")
USER_AGENT = "LokasiQ-ingest/1.0 (+https://github.com/Geisarrr/LokasiQ)"
RETRY_STATUS = {429, 500, 502, 503, 504}
EARTH_RADIUS_M = 6371008.8
# Bila server meminta jeda lebih lama dari ini, skrip berhenti dan bisa dilanjutkan nanti.
MAX_WAIT_S = 120.0
MAX_CONSECUTIVE_FAILURES = 3
EXIT_LIMITED = 75


class IngestError(RuntimeError):
    """Kegagalan yang perlu ditampilkan ke pengguna tanpa traceback."""

    def __init__(self, message: str, status: int | None = None) -> None:
        super().__init__(message)
        self.status = status


class RateLimitError(IngestError):
    """Kuota atau batas laju tercapai; melanjutkan ke zona berikutnya tidak ada gunanya."""


@dataclass(frozen=True)
class Area:
    code: str
    name: str
    city: str
    lat: float
    lng: float


def now_utc() -> str:
    return datetime.now(timezone.utc).isoformat(timespec="seconds")


def current_period() -> str:
    return datetime.now(WIB).strftime("%Y-%m")


def base_parser(description: str) -> argparse.ArgumentParser:
    parser = argparse.ArgumentParser(description=description)
    parser.add_argument("--areas", type=Path, default=DEFAULT_AREAS, help="CSV daftar zona")
    parser.add_argument("--only", help="Batasi ke area_code tertentu, pisahkan dengan koma")
    parser.add_argument("--period", default=current_period(), help="Periode data, format YYYY-MM")
    return parser


def add_restart(parser: argparse.ArgumentParser) -> None:
    parser.add_argument("--restart", action="store_true", help="Abaikan progres tersimpan, mulai dari awal")


def load_areas(path: Path, only: str | None = None) -> list[Area]:
    if not path.exists():
        raise IngestError(f"Daftar zona tidak ditemukan: {path}")

    with path.open(newline="", encoding="utf-8-sig") as handle:
        areas = [
            Area(r["area_code"], r["name"], r["city"], float(r["latitude"]), float(r["longitude"]))
            for r in csv.DictReader(handle)
        ]

    if only:
        wanted = {code.strip() for code in only.split(",") if code.strip()}
        unknown = wanted - {a.code for a in areas}
        if unknown:
            raise IngestError(f"area_code tidak dikenal: {', '.join(sorted(unknown))}")
        areas = [a for a in areas if a.code in wanted]

    if not areas:
        raise IngestError("Tidak ada zona untuk diproses.")
    return areas


def require_env(name: str) -> str:
    value = os.environ.get(name, "").strip()
    if not value:
        raise IngestError(f"Variabel lingkungan {name} belum diisi. Lihat ingest/README.md.")
    return value


def redact(text: str, secrets: Iterable[str]) -> str:
    for secret in secrets:
        if secret:
            text = text.replace(secret, "***")
    return text


def retry_after_seconds(response: requests.Response) -> float | None:
    """Header Retry-After boleh berupa jumlah detik atau tanggal HTTP."""
    value = response.headers.get("Retry-After", "").strip()
    if value.isdigit():
        return float(value)
    try:
        target = parsedate_to_datetime(value)
    except (TypeError, ValueError):
        return None
    if target.tzinfo is None:
        target = target.replace(tzinfo=timezone.utc)
    return max(0.0, (target - datetime.now(timezone.utc)).total_seconds())


def is_rate_limited(status: int, body: str) -> bool:
    # Sebagian layanan API dapat memakai HTTP 403 untuk kuota yang habis.
    return status == 429 or (
        status == 403 and re.search(r"over.{0,20}(limit|quota|queries)|(quota|limit).{0,20}exceed", body, re.I)
        is not None
    )


def http_request(
    method: str,
    url: str,
    *,
    retries: int = 3,
    timeout: float = 60,
    secrets: Iterable[str] = (),
    **kwargs: Any,
) -> requests.Response:
    """Permintaan HTTP dengan percobaan ulang; API key tidak pernah ikut tercetak."""
    headers = {"User-Agent": USER_AGENT, **kwargs.pop("headers", {})}
    message = ""
    status: int | None = None
    limited = False

    for attempt in range(retries + 1):
        wait = 5.0 * 2**attempt
        try:
            response = requests.request(method, url, headers=headers, timeout=timeout, **kwargs)
        except requests.RequestException as error:
            message = f"{type(error).__name__}: {error}"
            status, limited = None, False
        else:
            if response.ok:
                return response
            status = response.status_code
            body = "" if kwargs.get("stream") else response.text
            response.close()
            message = f"HTTP {status}: {body[:200]}"
            limited = is_rate_limited(status, body)
            if status not in RETRY_STATUS:
                break
            requested = retry_after_seconds(response)
            if requested is not None:
                wait = requested
                if wait > MAX_WAIT_S:
                    message += f" (server meminta menunggu {math.ceil(wait / 60)} menit)"
                    break
        if attempt < retries:
            log(f"  {'kena limit' if limited else 'gagal'}, mencoba lagi dalam {wait:.0f} detik")
            time.sleep(wait)

    kind = RateLimitError if limited else IngestError
    raise kind(redact(f"Permintaan gagal ({url}): {message}", secrets), status)


def get_json(response: requests.Response, source: str) -> Any:
    try:
        return response.json()
    except ValueError as error:
        raise IngestError(f"{source} tidak mengirim JSON yang valid.") from error


def download(url: str, target: Path, *, refresh: bool = False, retries: int = 5) -> Path:
    """Unduh berkas besar; unduhan terputus dilanjutkan, dan hasil parsial tidak pernah dianggap selesai."""
    if target.exists() and not refresh:
        log(f"Memakai berkas yang sudah ada: {target}")
        return target

    target.parent.mkdir(parents=True, exist_ok=True)
    partial = target.with_name(target.name + ".part")
    info = target.with_name(target.name + ".part.json")
    log(f"Mengunduh {url}")
    failures = 0
    while True:
        before = partial.stat().st_size if partial.exists() else 0
        try:
            _download_part(url, partial, info)
            break
        except requests.RequestException as error:
            gained = partial.stat().st_size > before
            failures = 1 if gained else failures + 1
            if failures > retries:
                raise IngestError(
                    f"Unduhan terputus: {type(error).__name__}. Jalankan perintah yang sama untuk melanjutkan."
                ) from error
            wait = min(5.0 * 2 ** (failures - 1), 60.0)
            log(f"  unduhan terputus ({type(error).__name__}), mencoba lagi dalam {wait:.0f} detik")
            time.sleep(wait)
    partial.replace(target)
    info.unlink(missing_ok=True)
    return target


def _download_part(url: str, partial: Path, info: Path) -> None:
    saved = load_json(info) or {}
    offset = partial.stat().st_size if partial.exists() else 0
    total, validator = saved.get("total"), saved.get("validator")
    if saved.get("url") != url or not validator or not total or offset > total:
        offset = 0
    if offset and offset == total:
        return

    headers = {"Accept-Encoding": "identity"}
    if offset:
        # If-Range: server mengirim ulang dari awal bila berkasnya sudah berubah.
        headers |= {"Range": f"bytes={offset}-", "If-Range": validator}
        log(f"  melanjutkan dari {offset / 1e6:.1f} MB ({100 * offset / total:.0f}%)")

    with http_request("GET", url, stream=True, timeout=120, headers=headers) as response:
        resumed = offset > 0 and response.status_code == 206
        if resumed and response.headers.get("Content-Range") != f"bytes {offset}-{total - 1}/{total}":
            partial.unlink()
            raise IngestError("Server mengirim potongan unduhan yang salah. Jalankan lagi untuk mengulang.")
        if offset and not resumed:
            log("  server tidak bisa melanjutkan unduhan ini; mengulang dari awal")

        with partial.open("ab" if resumed else "wb") as handle:
            if not resumed:
                encoded = bool(response.headers.get("Content-Encoding"))
                length = response.headers.get("Content-Length", "")
                total = int(length) if length.isdigit() and not encoded else None
                etag = response.headers.get("ETag", "")
                # ETag lemah tidak menjamin isi berkas identik, jadi tidak boleh dipakai untuk melanjutkan.
                strong = etag if etag and not etag.startswith("W/") else response.headers.get("Last-Modified")
                write_json(info, {"url": url, "total": total, "validator": strong})
            for chunk in response.iter_content(1024 * 1024):
                handle.write(chunk)

    written = partial.stat().st_size
    if total and written != total:
        raise requests.ConnectionError(f"Unduhan tidak lengkap: {written} dari {total} byte.")


def distance_m(lat1: float, lng1: float, lat2: float, lng2: float) -> float:
    """Jarak garis lurus haversine, sama dengan SpatialService di backend."""
    p1, p2 = math.radians(lat1), math.radians(lat2)
    a = (
        math.sin((p2 - p1) / 2) ** 2
        + math.cos(p1) * math.cos(p2) * math.sin(math.radians(lng2 - lng1) / 2) ** 2
    )
    return 2 * EARTH_RADIUS_M * math.asin(min(1.0, math.sqrt(a)))


def offset_point(lat: float, lng: float, north_m: float, east_m: float) -> tuple[float, float]:
    return (
        lat + math.degrees(north_m / EARTH_RADIUS_M),
        lng + math.degrees(east_m / (EARTH_RADIUS_M * math.cos(math.radians(lat)))),
    )


def count_within(distances: Iterable[float], radius: float) -> int:
    return sum(1 for d in distances if d <= radius)


def nearest(distances: Iterable[float]) -> int | None:
    values = list(distances)
    return round(min(values)) if values else None


def read_csv(path: Path) -> list[dict[str, str]]:
    if not path.exists():
        return []
    with path.open(newline="", encoding="utf-8") as handle:
        return list(csv.DictReader(handle))


def upsert_csv(
    path: Path,
    rows: list[dict[str, Any]],
    key: tuple[str, ...],
    preserve: tuple[str, ...] = (),
    quiet: bool = False,
) -> None:
    """Perbarui baris dengan kunci sama, pertahankan baris lain. None ditulis sebagai sel kosong.

    Kolom pada `preserve` diisi manusia dan tidak pernah ditimpa oleh skrip.
    """
    if not rows:
        return

    merged: dict[tuple[str, ...], dict[str, Any]] = {
        tuple(row[k] for k in key): dict(row) for row in read_csv(path)
    }
    for row in rows:
        clean = {k: "" if v is None else v for k, v in row.items()}
        row_key = tuple(str(clean[k]) for k in key)
        previous = merged.get(row_key, {})
        kept = {c: previous[c] for c in preserve if previous.get(c)}
        merged[row_key] = {**previous, **clean, **kept}

    fields = list(rows[0])
    for row in merged.values():
        fields += [name for name in row if name not in fields]

    path.parent.mkdir(parents=True, exist_ok=True)
    temporary = path.with_name(path.name + ".tmp")
    with temporary.open("w", newline="", encoding="utf-8") as handle:
        writer = csv.DictWriter(handle, fieldnames=fields, restval="")
        writer.writeheader()
        writer.writerows(merged[k] for k in sorted(merged))
    temporary.replace(path)
    if not quiet:
        log(f"Tersimpan: {path} ({len(rows)} baris baru/diperbarui, total {len(merged)})")


def write_json(path: Path, value: Any) -> None:
    """Tulis lewat berkas sementara supaya jeda di tengah jalan tidak meninggalkan JSON terpotong."""
    path.parent.mkdir(parents=True, exist_ok=True)
    temporary = path.with_name(path.name + ".tmp")
    temporary.write_text(json.dumps(value, ensure_ascii=False), encoding="utf-8")
    temporary.replace(path)


def load_json(path: Path) -> Any:
    """None bila berkas belum ada atau rusak."""
    try:
        return json.loads(path.read_text(encoding="utf-8"))
    except (FileNotFoundError, ValueError):
        return None


class Checkpoint:
    """Progres satu perintah. Perintah dengan argumen berbeda memakai catatan berbeda.

    Catatan dihapus setelah semuanya selesai, jadi perintah yang sama berikutnya mengambil data baru.
    """

    def __init__(
        self, name: str, settings: Any, *, restart: bool = False, max_age: timedelta | None = None,
    ) -> None:
        digest = hashlib.sha256(json.dumps(settings, sort_keys=True).encode()).hexdigest()[:12]
        self.path = STATE_DIR / f"{name}-{digest}.json"
        self.data: dict[str, Any] = {}
        self.started_at = now_utc()

        saved = None if restart else load_json(self.path)
        if not isinstance(saved, dict) or not isinstance(saved.get("data"), dict):
            return
        try:
            age = datetime.now(timezone.utc) - datetime.fromisoformat(saved["updated_at"])
        except (KeyError, TypeError, ValueError):
            return
        if max_age is None or age <= max_age:
            self.data = saved["data"]
            self.started_at = saved.get("started_at", self.started_at)

    def __contains__(self, item: str) -> bool:
        return item in self.data

    def mark(self, item: str, value: Any = True) -> None:
        self.data[item] = value
        write_json(self.path, {"started_at": self.started_at, "updated_at": now_utc(), "data": self.data})

    def clear(self) -> None:
        self.data = {}
        self.path.unlink(missing_ok=True)


def process_areas(
    areas: list[Area], checkpoint: Checkpoint, work: Callable[[Area], bool], delay: float,
) -> int:
    """Jalankan `work` per zona. `work` menyimpan hasilnya sendiri dan mengembalikan True bila memakai jaringan.

    Zona baru ditandai selesai setelah hasilnya tersimpan. Zona gagal dicoba lagi pada jalan berikutnya.
    """
    done = sum(area.code in checkpoint for area in areas)
    if done:
        log(f"Melanjutkan: {done} dari {len(areas)} zona sudah selesai (dimulai {checkpoint.started_at}).")

    failed: list[str] = []
    consecutive = 0
    for index, area in enumerate(areas, 1):
        if area.code in checkpoint:
            continue
        log(f"[{index}/{len(areas)}] {area.code}")
        used_network = True
        try:
            used_network = work(area)
        except RateLimitError:
            raise
        except IngestError as error:
            log(f"  dilewati: {error}")
            failed.append(area.code)
            consecutive += 1
            if consecutive >= MAX_CONSECUTIVE_FAILURES:
                raise IngestError(
                    f"{consecutive} zona berturut-turut gagal, server mungkin sedang bermasalah. "
                    "Progres tersimpan; jalankan perintah yang sama nanti."
                ) from error
        else:
            consecutive = 0
            checkpoint.mark(area.code)
        if used_network and index < len(areas):
            time.sleep(delay)

    if failed:
        log(f"{len(failed)} zona gagal; jalankan perintah yang sama untuk mengulang zona ini saja: {','.join(failed)}")
        return 1
    checkpoint.clear()
    log(f"Selesai: {len(areas)} zona.")
    return 0


def log(message: str) -> None:
    print(message, file=sys.stderr, flush=True)


def _pause(*_: Any) -> None:
    raise KeyboardInterrupt


def run(main: Any) -> None:
    signal.signal(signal.SIGTERM, _pause)
    try:
        code = main()
    except RateLimitError as error:
        log(f"KENA LIMIT: {error}")
        log("Progres tersimpan. Setelah limitnya pulih, jalankan perintah yang sama untuk melanjutkan.")
        code = EXIT_LIMITED
    except IngestError as error:
        log(f"GAGAL: {error}")
        code = 1
    except KeyboardInterrupt:
        log("\nDijeda. Jalankan perintah yang sama untuk melanjutkan.")
        code = 130
    sys.exit(code or 0)


def valid_period(value: str) -> str:
    if not re.fullmatch(r"\d{4}-(0[1-9]|1[0-2])", value):
        raise IngestError("Format --period harus YYYY-MM.")
    return value
