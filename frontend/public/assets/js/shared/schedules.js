import { update } from './store.js';
import { notify, confirmDialog } from './ui.js';
export function schedules() {
  document.querySelectorAll('[data-schedule]').forEach(b => b.addEventListener('click', async () => {
    const result = await confirmDialog({
      title: b.dataset.schedule,
      description: 'Waktu dicatat sebagai usulan. Jadwal baru berlaku setelah admin mencatat kesepakatan pelanggan dan mitra.',
      confirm: 'Simpan usulan',
      fields: [{
        name: 'date',
        label: 'Tanggal usulan',
        type: 'date'
      }, {
        name: 'time',
        label: 'Waktu WIB',
        type: 'time'
      }, {
        name: 'reason',
        label: 'Agenda / alasan',
        type: 'textarea'
      }]
    });
    if (result) {
      update(s => {
        s.scheduleProposal = result;
      });
      const panel = document.querySelector('[data-schedule-result]');
      if (panel) {
        panel.hidden = false;
        panel.textContent = 'Usulan ' + result.date + ', ' + result.time + ' WIB — menunggu kesepakatan. Hak reschedule belum terpakai.';
      }
      notify('Usulan jadwal contoh tersimpan.');
    }
  }));
}
