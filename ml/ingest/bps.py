"""BPS WebAPI: statistik tingkat kota/kabupaten sebagai konteks, bukan data satu titik.

Jalankan dari folder ml/ (butuh BPS_API_KEY):
    python -m ingest.bps domains --search jakarta
    python -m ingest.bps vars --domain 3171 --search penduduk
    python -m ingest.bps periods --domain 3171 --var 123
    python -m ingest.bps data --domain 3171 --var 123 --period-id 125
"""

from __future__ import annotations

import argparse
import itertools
import time
from datetime import timedelta
from typing import Any

from ingest.common import (
    FEATURE_DIR, Checkpoint, IngestError, add_restart, get_json, http_request, log, now_utc,
    require_env, run, upsert_csv,
)

BASE = "https://webapi.bps.go.id/v1/api"


def call(path: str, key: str, **params: Any) -> dict[str, Any]:
    response = http_request("GET", f"{BASE}/{path}/key/{key}", params=params, secrets=[key])
    payload = get_json(response, "BPS")
    if payload.get("status") != "OK":
        raise IngestError(f"BPS: {payload.get('message') or payload.get('status')}")
    if payload.get("data-availability") == "not-available":
        raise IngestError("BPS: data tidak tersedia untuk pilihan ini.")
    return payload


def fetch_list(path: str, key: str, *, restart: bool = False, **params: Any) -> list[dict[str, Any]]:
    """Daftar BPS berbentuk [info halaman, isi]; halaman yang sudah terambil tidak diminta ulang."""
    checkpoint = Checkpoint("bps", [path, params], restart=restart, max_age=timedelta(days=1))
    saved = checkpoint.data.get("progress", {"page": 0, "items": []})
    items: list[dict[str, Any]] = saved["items"]
    page = saved["page"] + 1
    if page > 1:
        log(f"Melanjutkan dari halaman {page}.")
    while True:
        data = call(path, key, page=page, **params).get("data")
        if not isinstance(data, list) or len(data) < 2:
            raise IngestError("Format daftar BPS tidak sesuai perkiraan.")
        items += data[1]
        if page >= int(data[0].get("pages") or 1):
            checkpoint.clear()
            return items
        checkpoint.mark("progress", {"page": page, "items": items})
        page += 1
        time.sleep(0.5)


def parse_data(payload: dict[str, Any]) -> list[dict[str, Any]]:
    """Kunci datacontent = vervar + var + turvar + tahun + turtahun."""
    try:
        variable = payload["var"][0]
        content = payload["datacontent"]
        dimensions = [
            payload[name] or [{"val": 0, "label": ""}]
            for name in ("vervar", "turvar", "tahun", "turtahun")
        ]
    except (KeyError, IndexError, TypeError) as error:
        raise IngestError("Format data BPS tidak sesuai perkiraan.") from error

    rows = []
    for region, derived, year, part in itertools.product(*dimensions):
        code = f"{region['val']}{variable['val']}{derived['val']}{year['val']}{part['val']}"
        if code in content:
            rows.append({
                "var_id": variable["val"], "variable": variable["label"], "unit": variable.get("unit"),
                "region_id": region["val"], "region": region["label"], "derived": derived["label"],
                "year": year["label"], "part": part["label"], "value": content[code],
            })
    if content and not rows:
        raise IngestError("Kunci datacontent BPS tidak dapat dicocokkan.")
    return rows


def show(items: list[dict[str, Any]], fields: tuple[str, ...], search: str | None) -> None:
    shown = 0
    for item in items:
        line = " | ".join(str(item.get(field, "")) for field in fields)
        if not search or search.casefold() in line.casefold():
            print(line)
            shown += 1
    log(f"{shown} dari {len(items)} item")


def main() -> int:
    parser = argparse.ArgumentParser(description="Ambil statistik wilayah dari BPS WebAPI.")
    commands = parser.add_subparsers(dest="command", required=True)
    domains = commands.add_parser("domains", help="Cari kode kota/kabupaten")
    variables = commands.add_parser("vars", help="Cari ID variabel")
    periods = commands.add_parser("periods", help="Lihat ID periode sebuah variabel")
    data = commands.add_parser("data", help="Simpan nilai ke CSV")
    for command in (domains, variables):
        command.add_argument("--search")
    for command in (variables, periods):
        add_restart(command)
    for command in (variables, periods, data):
        command.add_argument("--domain", required=True)
    for command in (periods, data):
        command.add_argument("--var", type=int, required=True)
    data.add_argument("--period-id", required=True, help="Satu ID, daftar 100;101, atau rentang 100:105")
    args = parser.parse_args()
    key = require_env("BPS_API_KEY")

    if args.command == "domains":
        payload = call("domain/type/all", key).get("data") or []
        if len(payload) < 2:
            raise IngestError("Format daftar domain BPS tidak sesuai perkiraan.")
        show(payload[1], ("domain_id", "domain_name"), args.search)
    elif args.command == "vars":
        items = fetch_list(f"list/model/var/domain/{args.domain}", key, restart=args.restart, lang="ind")
        show(items, ("var_id", "title", "unit"), args.search)
    elif args.command == "periods":
        items = fetch_list(f"list/model/th/domain/{args.domain}", key, restart=args.restart, var=args.var)
        show(items, ("th_id", "th"), None)
    else:
        payload = call(
            f"list/model/data/domain/{args.domain}/var/{args.var}/th/{args.period_id}", key, lang="ind",
        )
        rows = [
            {"domain": args.domain, **row, "source": "BPS WebAPI", "retrieved_at": now_utc()}
            for row in parse_data(payload)
        ]
        if not rows:
            raise IngestError("BPS tidak mengembalikan nilai.")
        upsert_csv(
            FEATURE_DIR / "bps.csv", rows,
            ("domain", "var_id", "region_id", "derived", "year", "part"),
        )
    return 0


if __name__ == "__main__":
    run(main)
