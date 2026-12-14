import { read, update } from '../../shared/store.js';
import { notify, confirmDialog } from '../../shared/ui.js';
export function init() {
  const id = '101';
  function sync() {
    const status = read().offers[id] || 'offered';
    document.querySelector('[data-offer-actions]').hidden = status !== 'offered';
    document.querySelector('[data-offer-accepted]').hidden = status !== 'accepted';
    const badge = document.querySelector('[data-offer-status]');
    badge.textContent = status === 'accepted' ? 'Diterima — simulasi' : status === 'declined' ? 'Ditolak — simulasi' : 'Menunggu respons';
  }
  document.querySelectorAll('[data-offer]').forEach(b => b.addEventListener('click', async () => {
    const accept = b.dataset.offer === 'accept';
    const result = await confirmDialog({
      title: accept ? 'Terima penugasan Ruang Seduh?' : 'Tolak tawaran Ruang Seduh?',
      description: accept ? 'Anda akan meninjau bukti, menyusun metode dan laporan, serta mengikuti konsultasi. Ini mengubah state contoh di browser.' : 'Tawaran akan ditandai ditolak. Tenggat pelanggan tetap berjalan.',
      confirm: accept ? 'Terima penugasan' : 'Tolak tawaran',
      fields: accept ? [] : [{
        name: 'reason',
        label: 'Alasan penolakan',
        type: 'textarea'
      }]
    });
    if (result) {
      update(s => s.offers[id] = accept ? 'accepted' : 'declined');
      sync();
    }
  }));
  sync();
}
