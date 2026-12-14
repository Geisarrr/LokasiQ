import { read, update } from './store.js';
import { notify, confirmDialog } from './ui.js';
export function areas() {
  const checkboxes = [...document.querySelectorAll('[data-area-check]')];
  const chosen = new Set(read().areas);
  checkboxes.forEach(c => c.checked = chosen.has(c.value));
  const count = document.querySelector('[data-area-count]');
  function updateCount() {
    if (count) count.textContent = checkboxes.filter(c => c.checked).length + ' area dipilih';
  }
  checkboxes.forEach(c => c.addEventListener('change', () => {
    if (checkboxes.filter(n => n.checked).length > 3) {
      c.checked = false;
      notify('Pilih maksimal 3 area pada konfigurasi contoh.');
    }
    updateCount();
  }));
  document.querySelector('[data-confirm-areas]')?.addEventListener('click', async () => {
    const selected = checkboxes.filter(c => c.checked);
    if (!selected.length) {
      notify('Pilih minimal satu area terlebih dahulu.');
      return;
    }
    const ok = await confirmDialog({
      title: 'Konfirmasi pilihan area?',
      description: 'Ruang Seduh · ' + selected.map(c => c.dataset.label).join(', ') + '. Pilihan menjadi acuan pencarian properti pada simulasi ini.',
      confirm: 'Konfirmasi area'
    });
    if (ok) {
      update(s => s.areas = selected.map(c => c.value));
      const result = document.querySelector('[data-area-result]');
      if (result) {
        result.hidden = false;
        result.textContent = 'Pilihan tersimpan: ' + selected.map(c => c.dataset.label).join(', ') + '. Tahap berikutnya: pencarian dan verifikasi properti.';
      }
      notify('Pilihan area tersimpan.');
    }
  });
  updateCount();
}
