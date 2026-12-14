import { read, update } from '../../shared/store.js';
import { notify, confirmDialog } from '../../shared/ui.js';
export function init() {
  document.querySelector('[data-approve-refund]')?.addEventListener('click', async () => {
    const ok = await confirmDialog({
      title: 'Setujui refund RF-105?',
      description: 'Ruang Pagi · nominal simulasi Rp1.500.000. Setelah persetujuan, status menjadi diproses penyedia; dana belum dinyatakan diterima. Tidak ada transaksi nyata.',
      confirm: 'Setujui simulasi'
    });
    if (ok) {
      update(s => s.refunds['105'] = 'Diproses penyedia');
      document.querySelector('[data-refund-status]').textContent = 'Diproses penyedia';
      document.querySelector('[data-refund-detail]').hidden = false;
    }
  });
  if (read().refunds['105']) document.querySelector('[data-refund-status]').textContent = read().refunds['105'];
}
