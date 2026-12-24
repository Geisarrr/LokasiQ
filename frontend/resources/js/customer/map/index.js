import { areas } from '../../shared/areas.js';

function escapeHtml(value) {
  return String(value ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

function tierVisual(label) {
  const normalized = String(label || '').toLowerCase();
  if (normalized.includes('sangat potensial')) return { cls: 'ml-tier-1', ring: 'var(--tier-1-ring)' };
  if (normalized === 'potensial') return { cls: 'ml-tier-2', ring: 'var(--tier-2-ring)' };
  if (normalized.includes('cukup')) return { cls: 'ml-tier-3', ring: 'var(--tier-3-ring)' };
  if (normalized.includes('kurang')) return { cls: 'ml-tier-4', ring: 'var(--tier-4-ring)' };
  return { cls: 'ml-tier-5', ring: 'var(--tier-5-ring)' };
}

function initMlCartographyStudio() {
  const root = document.querySelector('[data-ml-explorer]');
  if (!root) return;

  const endpoint = root.dataset.endpoint;
  const csrf = root.dataset.csrf || '';
  const form = root.querySelector('[data-ml-form]');
  const statusEl = root.querySelector('[data-ml-status]');
  const errorEl = root.querySelector('[data-ml-error]');
  const resultEl = root.querySelector('[data-ml-result]');
  const submitBtn = root.querySelector('[data-ml-submit]');
  const mapHintEl = root.querySelector('[data-ml-map-hint]');
  const conceptButtons = [...root.querySelectorAll('[data-ml-concept]')];

  let activeConcept = 'takeaway';
  let map = null;
  let activeMarker = null;
  let activeCircle = null;
  let altLayer = null;

  // Initialize Leaflet interactive map when CDN script is available
  const mapContainer = document.getElementById('lq-leaflet-map');
  if (mapContainer && typeof window.L !== 'undefined') {
    const L = window.L;
    map = L.map(mapContainer, {
      center: [-6.2442, 106.7995],
      zoom: 13,
      zoomControl: true,
      scrollWheelZoom: true,
    });

    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
      attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
      subdomains: 'abcd',
      maxZoom: 19,
    }).addTo(map);

    altLayer = L.layerGroup().addTo(map);

    map.on('click', event => {
      const lat = Number(event.latlng.lat.toFixed(5));
      const lng = Number(event.latlng.lng.toFixed(5));
      form.elements.lat.value = lat;
      form.elements.lng.value = lng;
      analyze(lat, lng, activeConcept, false);
    });
  } else if (mapContainer) {
    mapContainer.innerHTML = '<div style="display:grid;place-items:center;height:100%;padding:24px;text-align:center;color:var(--secondary)"><p>Peta eksternal sedang offline — gunakan tombol lokasi cepat atau koordinat di bawah untuk tetap menjalankan analisis ML.</p></div>';
  }

  function updateMapPin(lat, lng, alternatives = [], fly = true) {
    if (!map || typeof window.L === 'undefined') return;
    const L = window.L;

    if (activeMarker) map.removeLayer(activeMarker);
    if (activeCircle) map.removeLayer(activeCircle);
    if (altLayer) altLayer.clearLayers();

    activeCircle = L.circle([lat, lng], {
      radius: 1000,
      color: '#b0743f',
      weight: 1.5,
      fillColor: '#b0743f',
      fillOpacity: 0.12,
    }).addTo(map);

    activeMarker = L.circleMarker([lat, lng], {
      radius: 9,
      color: '#fffdf9',
      weight: 3,
      fillColor: '#1e1512',
      fillOpacity: 1,
    })
      .addTo(map)
      .bindPopup(`<strong>Titik Dipilih</strong><br>${lat.toFixed(4)}, ${lng.toFixed(4)}`);

    alternatives.forEach(alt => {
      const m = L.circleMarker([alt.lat, alt.lng], {
        radius: 7,
        color: '#fffdf9',
        weight: 2,
        fillColor: '#22784e',
        fillOpacity: 0.95,
      })
        .addTo(altLayer)
        .bindTooltip(`Alternatif · Skor ${alt.skor} (${alt.tier_kelayakan})`, { direction: 'top' });

      m.on('click', () => {
        form.elements.lat.value = alt.lat;
        form.elements.lng.value = alt.lng;
        analyze(alt.lat, alt.lng, activeConcept, true);
      });
    });

    if (fly) {
      map.flyTo([lat, lng], 13, { duration: 0.65 });
    }
  }

  function setConcept(nextConcept, triggerFetch = true) {
    activeConcept = nextConcept;
    form.elements.concept.value = nextConcept;
    conceptButtons.forEach(btn => {
      btn.setAttribute('aria-pressed', btn.dataset.mlConcept === nextConcept ? 'true' : 'false');
    });
    if (triggerFetch) {
      analyze(form.elements.lat.value, form.elements.lng.value, activeConcept, false);
    }
  }

  async function analyze(latRaw, lngRaw, concept, fly = true) {
    const lat = Number(latRaw);
    const lng = Number(lngRaw);
    if (Number.isNaN(lat) || Number.isNaN(lng)) return;

    statusEl.hidden = false;
    errorEl.hidden = true;
    resultEl.hidden = true;
    if (submitBtn) submitBtn.disabled = true;

    updateMapPin(lat, lng, [], fly);

    try {
      const response = await fetch(endpoint, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-CSRF-TOKEN': csrf,
        },
        body: JSON.stringify({ lat, lng, concept }),
      });

      const data = await response.json().catch(() => ({}));
      statusEl.hidden = true;

      if (!response.ok || !data.ok) {
        const extra = data.distance_outside_m
          ? ` (sekitar ${Number(data.distance_outside_m).toLocaleString('id-ID')} m di luar cakupan Jabodetabek)`
          : '';
        errorEl.innerHTML = `
          <div>
            <strong>${escapeHtml(data.error_code === 'OUT_OF_JABODETABEK_COVERAGE' ? 'Di Luar Cakupan Jabodetabek (AC-44)' : 'Analisis Belum Tersedia')}</strong>
            <p class="small" style="margin-top:4px">${escapeHtml(data.message || 'Gagal mengambil skor lokasi.')}${escapeHtml(extra)}</p>
          </div>
        `;
        errorEl.hidden = false;
        if (mapHintEl) mapHintEl.textContent = 'Titik berada di luar cakupan Jabodetabek — pilih area di peta Jabodetabek';
        return;
      }

      updateMapPin(lat, lng, data.alternatif_terdekat || [], fly);
      if (mapHintEl) {
        mapHintEl.textContent = `${data.city} · H3 ${data.h3_index} · Radius 1 km`;
      }

      const score = Number(data.skor || 0);
      const tier = tierVisual(data.tier_kelayakan);
      const radius = 38;
      const circumference = 2 * Math.PI * radius;
      const dashOffset = circumference * (1 - Math.max(0, Math.min(100, score)) / 100);

      const breakdownHtml = (data.breakdown || [])
        .map(item => {
          const delta = Number(item.vs_jabodetabek_avg || 0);
          const deltaStr = `${delta >= 0 ? '+' : ''}${delta.toFixed(1)} vs rata-rata`;
          return `
            <div class="ml-mcda-row">
              <div class="ml-mcda-head">
                <span>${escapeHtml(item.label)} <small class="muted">(${escapeHtml(item.weight_pct)}%)</small></span>
                <span class="ml-mcda-meta">${escapeHtml(item.sub_score)}/100 · ${escapeHtml(deltaStr)}</span>
              </div>
              <div class="ml-mcda-track">
                <div class="ml-mcda-fill" style="width:${Math.max(2, Math.min(100, Number(item.sub_score || 0)))}%"></div>
              </div>
            </div>
          `;
        })
        .join('');

      const positives = (data.alasan?.positif || []).map(item => `<li>${escapeHtml(item)}</li>`).join('');
      const negatives = (data.alasan?.negatif || []).map(item => `<li>${escapeHtml(item)}</li>`).join('');

      const warningsHtml = (data.peringatan_khusus || []).length
        ? `<div class="notice warning" style="margin:0"><div class="small"><strong>Peringatan khusus kawasan:</strong><ul style="margin:6px 0 0;padding-left:16px">${data.peringatan_khusus.map(w => `<li>${escapeHtml(w)}</li>`).join('')}</ul></div></div>`
        : '';

      const altsHtml = (data.alternatif_terdekat || []).length
        ? `<div>
            <span class="eyebrow">ALTERNATIF TERDEKAT SKOR LEBIH TINGGI (≤ 2 KM)</span>
            <div class="ml-alt-list">
              ${data.alternatif_terdekat
                .map(
                  a => `
                <button class="ml-alt-card" type="button" data-ml-alt="${a.lat},${a.lng}">
                  <strong>${escapeHtml(a.skor)} / 100</strong>
                  <span>${escapeHtml(a.tier_kelayakan)} · ${Number(a.jarak_m).toLocaleString('id-ID')} m</span>
                </button>`
                )
                .join('')}
            </div>
          </div>`
        : '';

      const unknownsHtml = (data.komponen_tidak_diketahui || []).length
        ? `<div>
            <span class="eyebrow">KOMPONEN BELUM TERSEDIA (AC-05)</span>
            <div class="ml-chip-row">${data.komponen_tidak_diketahui.map(c => `<span class="ml-chip">${escapeHtml(c)}</span>`).join('')}</div>
          </div>`
        : '';

      resultEl.innerHTML = `
        <div style="display:flex;flex-direction:column;gap:16px">
          <div class="ml-score-hero">
            <div class="ml-gauge" aria-label="Skor indikatif ${escapeHtml(score)} dari 100">
              <svg viewBox="0 0 92 92">
                <circle class="ml-gauge-track" cx="46" cy="46" r="${radius}"></circle>
                <circle class="ml-gauge-arc" cx="46" cy="46" r="${radius}" stroke-dasharray="${circumference.toFixed(2)}" stroke-dashoffset="${dashOffset.toFixed(2)}" style="stroke:${tier.ring}"></circle>
              </svg>
              <div class="ml-gauge-value">
                <strong>${escapeHtml(score.toFixed(1))}</strong>
                <span>/ 100</span>
              </div>
            </div>
            <div style="min-width:0;flex:1">
              <span class="eyebrow">${escapeHtml(data.city)} · ${escapeHtml(data.konsep === 'dine_in' ? 'DINE-IN' : 'TAKEAWAY')}</span>
              <div style="margin:6px 0 8px;display:flex;flex-wrap:wrap;gap:6px;align-items:center">
                <span class="ml-tier-pill ${tier.cls}">${escapeHtml(data.tier_kelayakan)}</span>
                <span class="ml-chip">Klaster #${escapeHtml(data.klaster_peringkat?.rank)} · ${escapeHtml(data.klaster_peringkat?.label)}</span>
              </div>
              <p class="small muted" style="line-height:1.45">${escapeHtml(data.tipe_kawasan)} · <strong>${escapeHtml(data.saturasi)}</strong></p>
              <p class="caption" style="margin-top:4px;font-family:var(--font-mono)">Status: ${escapeHtml(data.status_skor)}</p>
            </div>
          </div>

          <div class="ml-kpi-strip">
            <div class="ml-kpi-tile">
              <small>Penduduk 1 km</small>
              <strong>${Number(data.ringkasan_data?.penduduk_1km || 0).toLocaleString('id-ID')}</strong>
            </div>
            <div class="ml-kpi-tile">
              <small>Kafe sejenis 1 km</small>
              <strong>${Number(data.ringkasan_data?.kafe_1km || 0).toLocaleString('id-ID')}</strong>
            </div>
            <div class="ml-kpi-tile">
              <small>Halte TJ terdekat</small>
              <strong>${Number(data.ringkasan_data?.jarak_halte_tj_m || 0).toLocaleString('id-ID')} m</strong>
            </div>
          </div>

          <div>
            <span class="eyebrow" style="display:block;margin-bottom:10px">KOMPOSISI SKOR MCDA &amp; ML</span>
            <div class="ml-mcda-list">${breakdownHtml}</div>
          </div>

          <div class="ml-reasons-grid">
            <div class="ml-reason-box ml-reason-box--pos">
              <h4>Faktor Pendukung</h4>
              <ul>${positives}</ul>
            </div>
            <div class="ml-reason-box ml-reason-box--neg">
              <h4>Risiko &amp; Catatan</h4>
              <ul>${negatives}</ul>
            </div>
          </div>

          ${warningsHtml}
          ${altsHtml}
          ${unknownsHtml}

          <div class="ml-footnote">
            ${escapeHtml(data.disclaimer)}<br>
            <strong>${escapeHtml(data.atribusi)}</strong>
          </div>
        </div>
      `;
      resultEl.hidden = false;

      resultEl.querySelectorAll('[data-ml-alt]').forEach(btn => {
        btn.addEventListener('click', () => {
          const [aLat, aLng] = btn.dataset.mlAlt.split(',');
          form.elements.lat.value = aLat;
          form.elements.lng.value = aLng;
          analyze(aLat, aLng, activeConcept, true);
        });
      });
    } catch {
      statusEl.hidden = true;
      errorEl.innerHTML = '<div><strong>Layanan ML Tidak Terjangkau</strong><p class="small" style="margin-top:4px">Pastikan server FastAPI (port 8001) sedang aktif agar skor spasial langsung muncul.</p></div>';
      errorEl.hidden = false;
    } finally {
      if (submitBtn) submitBtn.disabled = false;
    }
  }

  conceptButtons.forEach(btn => {
    btn.addEventListener('click', () => setConcept(btn.dataset.mlConcept, true));
  });

  form.addEventListener('submit', event => {
    event.preventDefault();
    analyze(form.elements.lat.value, form.elements.lng.value, activeConcept, true);
  });

  root.querySelectorAll('[data-ml-preset]').forEach(btn => {
    btn.addEventListener('click', () => {
      const [pLat, pLng] = btn.dataset.mlPreset.split(',');
      form.elements.lat.value = pLat;
      form.elements.lng.value = pLng;
      analyze(pLat, pLng, activeConcept, true);
    });
  });

  // Auto-load initial Jabodetabek analysis (or city/concept passed from Customer Home search)
  const params = new URLSearchParams(location.search);
  const initialConceptParam = (params.get('concept') || '').toLowerCase();
  if (initialConceptParam.includes('dine')) {
    setConcept('dine_in', false);
  }
  const cityCoords = {
    'Jakarta Selatan': [-6.2442, 106.7995],
    'Tangerang Selatan': [-6.279, 106.719],
    'Kota Tangerang Selatan': [-6.279, 106.719],
    Depok: [-6.368, 106.834],
    'Kota Bekasi': [-6.2896, 106.9842],
  };
  const chosenCity = cityCoords[params.get('city')];
  if (chosenCity) {
    form.elements.lat.value = chosenCity[0];
    form.elements.lng.value = chosenCity[1];
  }
  analyze(form.elements.lat.value, form.elements.lng.value, activeConcept, true);
}

export function init() {
  areas();
  initMlCartographyStudio();

  const form = document.querySelector('[data-corridor-filter]');
  if (!form) return;
  const search = form.elements.search;
  const city = form.elements.city;
  const params = new URLSearchParams(location.search);
  const focusedArea = {
    tebet: 'Tebet',
    bintaro: 'Bintaro',
    margonda: 'Margonda',
  }[params.get('area')];
  if (focusedArea) search.value = focusedArea;
  if ([...city.options].some(option => option.value === params.get('city'))) city.value = params.get('city');
  const cards = [...document.querySelectorAll('[data-corridor-list] .cx-corridor')];
  function filter() {
    cards.forEach(card => {
      const text = card.textContent.toLocaleLowerCase('id');
      card.hidden = !text.includes(search.value.toLocaleLowerCase('id')) || (city.value !== 'all' && !text.includes(city.value.toLocaleLowerCase('id')));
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
