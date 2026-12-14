import { read } from '../../shared/store.js';
export function init() {
  const d = read().draft;
  const target = document.querySelector('[data-checkout-draft]');
  if (d.plan && target) target.textContent = [d.plan, d.concept, d.city, 'Sewa maksimal Rp' + Number(d.budget || 0).toLocaleString('id-ID') + ' / tahun', d.size + ' m²'].join(' · ');
}
