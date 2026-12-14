import { read, update } from './store.js';
import { notify, confirmDialog } from './ui.js';
export function support() {
  document.querySelectorAll('[data-request]').forEach(button => button.addEventListener('click', async () => {
    const kind = button.dataset.request;
    const result = await confirmDialog({
      title: kind,
      description: 'Pesanan #LKQ-2026-' + document.body.dataset.order + '. Permintaan perlu ditinjau sebelum keputusan layanan berlaku.',
      confirm: 'Kirim permintaan contoh',
      fields: [{
        name: 'reason',
        label: 'Alasan dan konteks',
        type: 'textarea'
      }]
    });
    if (result) {
      update(s => s.requests.push({
        id: Date.now(),
        order: document.body.dataset.order,
        kind,
        reason: result.reason,
        status: 'Menunggu peninjauan admin'
      }));
      renderRequests();
      notify('Permintaan contoh tersimpan untuk ditinjau.');
    }
  }));
  renderRequests();
}
export function renderRequests() {
  const container = document.querySelector('[data-request-history]');
  if (!container) return;
  container.replaceChildren();
  const order = document.body.dataset.role === 'admin' ? null : document.body.dataset.order;
  for (const r of read().requests.filter(r => !order || r.order === order)) {
    const article = document.createElement('article');
    article.className = 'panel';
    const h = document.createElement('h3');
    h.textContent = r.kind + ' · #' + r.order;
    const p = document.createElement('p');
    p.textContent = r.reason;
    const small = document.createElement('small');
    small.className = 'caption';
    small.textContent = r.status;
    article.append(h, p, small);
    container.append(article);
  }
}
