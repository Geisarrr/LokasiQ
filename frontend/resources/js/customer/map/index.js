import { areas } from '../../shared/areas.js';

function escapeHtml(value) {
  return String(value ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

function initMlExplorer() {
  const root = document.querySelector('[data-ml-explorer]');
  if (!root) return;

  const endpoint = root.dataset.endpoint;
  const csrf = root.dataset.csrf || '';
  const form = root.querySelector('[data-ml-form]');
  const statusEl = root.querySelector('[data-ml-status]');
  const errorEl = root.querySelector('[data-ml-error]');
  const resultEl = root.querySelector('[data-ml-result]');
  const submitBtn = root.querySelector('[data-ml-submit]');

  async function analyze(lat, lng, concept) {
    statusEl.hidden = false;
    statusEl.textContent = 'Menghitung skor spasial indikatif dari layanan ML LokasiQ...';
    errorEl.hidden = true;
    resultEl.hidden = true;
    if (submitBtn) submitBtn.disabled = true;

    try {
      const response = await fetch(endpoint, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-CSRF-TOKEN': csrf,
        },
        body: JSON.stringify({
          lat: Number(lat),
          lng: Number(lng),
          concept,
        }),
      });

      const data = await response.json().catch(() => ({}));
      statusEl.hidden = true;

      if (!response.ok || !data.ok) {
        const extra = data.distance_outside_m
          ? ` (jarak sekitar ${Number(data.distance_outside_m).toLocaleString('id-ID')} m di luar cakupan Jabodetabek)`
          : '';
        errorEl.textContent = `${data.message || 'Gagal mengambil skor lokasi.'}${extra}`;
        errorEl.hidden = false;
        return;
      }

      const positives = (data.alasan?.positif || []).map(item => `<li>${escapeHtml(item)}</li>`).join('');
      const negatives = (data.alasan?.negatif || []).map(item => `<li>${escapeHtml(item)}</li>`).join('');
      const warnings = (data.peringatan_khusus || []).length
        ? `<div class="notice warning" style="margin-top:12px"><strong>Peringatan khusus:</strong><ul>${data.peringatan_khusus.map(w => `<li>${escapeHtml(w)}</li>`).join('')}</ul></div>`
        : '';
      const unknowns = (data.komponen_tidak_diketahui || []).length
        ? `<p class="small muted" style="margin-top:10px"><strong>Komponen belum tersedia (AC-05):</strong> ${data.komponen_tidak_diketahui.map(escapeHtml).join(', ')}</p>`
        : '';
      const alts = (data.alternatif_terdekat || []).length
        ? `<div style="margin-top:12px"><strong class="small">Alternatif sel terdekat dengan skor lebih tinggi:</strong><div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:6px">${data.alternatif_terdekat.map(a => `<button class="button" type="button" data-ml-alt="${a.lat},${a.lng}">Skor ${escapeHtml(a.skor)} (${escapeHtml(a.tier_kelayakan)}) · ${Number(a.jarak_m).toLocaleString('id-ID')} m</button>`).join('')}</div></div>`
        : '';

      resultEl.innerHTML = `
        <div class="panel" style="padding:18px;border:1px solid rgba(0,0,0,.08);border-radius:14px">
          <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;align-items:center">
            <div>
              <span class="eyebrow">${escapeHtml(data.city)} · ${escapeHtml(data.konsep === 'dine_in' ? 'DINE-IN' : 'TAKEAWAY')} · ${escapeHtml(data.status_skor)}</span>
              <h3 style="margin:4px 0">Skor Indikatif: ${escapeHtml(data.skor)} / 100 — ${escapeHtml(data.tier_kelayakan)}</h3>
              <p class="small muted">Klaster Peringkat #${escapeHtml(data.klaster_peringkat?.rank)} (${escapeHtml(data.klaster_peringkat?.label)}) · ${escapeHtml(data.tipe_kawasan)} · ${escapeHtml(data.saturasi)}</p>
            </div>
            <div class="small muted">
              <div>Penduduk 1 km: <strong>${Number(data.ringkasan_data?.penduduk_1km || 0).toLocaleString('id-ID')}</strong> jiwa</div>
              <div>Kafe 1 km: <strong>${Number(data.ringkasan_data?.kafe_1km || 0).toLocaleString('id-ID')}</strong> gerai</div>
              <div>Halte TJ terdekat: <strong>${Number(data.ringkasan_data?.jarak_halte_tj_m || 0).toLocaleString('id-ID')}</strong> m</div>
            </div>
          </div>
          <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;margin-top:14px">
            <div><strong class="small">Faktor Pendukung</strong><ul class="small">${positives}</ul></div>
            <div><strong class="small">Faktor Risiko / Catatan</strong><ul class="small">${negatives}</ul></div>
          </div>
          ${warnings}
          ${alts}
          ${unknowns}
          <p class="caption" style="margin-top:12px">${escapeHtml(data.disclaimer)} · ${escapeHtml(data.atribusi)}</p>
        </div>
      `;
      resultEl.hidden = false;

      resultEl.querySelectorAll('[data-ml-alt]').forEach(btn => {
        btn.addEventListener('click', () => {
          const [aLat, aLng] = btn.dataset.mlAlt.split(',');
          form.elements.lat.value = aLat;
          form.elements.lng.value = aLng;
          analyze(aLat, aLng, form.elements.concept.value);
        });
      });
    } catch {
      statusEl.hidden = true;
      errorEl.textContent = 'Tidak dapat terhubung ke server LokasiQ. Pastikan layanan backend dan ML sedang aktif.';
      errorEl.hidden = false;
    } finally {
      if (submitBtn) submitBtn.disabled = false;
    }
  }

  form.addEventListener('submit', event => {
    event.preventDefault();
    analyze(form.elements.lat.value, form.elements.lng.value, form.elements.concept.value);
  });

  root.querySelectorAll('[data-ml-preset]').forEach(btn => {
    btn.addEventListener('click', () => {
      const [pLat, pLng] = btn.dataset.mlPreset.split(',');
      form.elements.lat.value = pLat;
      form.elements.lng.value = pLng;
      analyze(pLat, pLng, form.elements.concept.value);
    });
  });
}

export function init() {
  areas();
  initMlExplorer();

  const form = document.querySelector('[data-corridor-filter]');
  if (!form) return;
  const search = form.elements.search;
  const city = form.elements.city;
  const params = new URLSearchParams(location.search);
  const focusedArea = {
    tebet: 'Tebet',
    bintaro: 'Bintaro',
    margonda: 'Margonda'
  }[params.get('area')];
  if (focusedArea) search.value = focusedArea;
  if ([...city.options].some(option => option.value === params.get('city'))) city.value = params.get('city');
  const cards = [...document.querySelectorAll('[data-corridor-list] .cx-corridor')];
  function filter() {
    cards.forEach(card => {
      const text = card.textContent.toLocaleLowerCase('id');
      card.hidden = !text.includes(search.value.toLocaleLowerCase('id')) || city.value !== 'all' && !text.includes(city.value.toLocaleLowerCase('id'));
    });
    document.querySelector('[data-corridor-empty]').hidden = cards.some(card => !card.hidden);
  }
  form.addEventListener('submit', event => event.preventDefault());
  form.addEventListener('input', filter);
  form.addEventListener('reset', () => {
    search.value = '';
    city.value = 'all';
    filter();
  });
  filter();
}
