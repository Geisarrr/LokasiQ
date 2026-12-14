import { read, update } from '../../shared/store.js';
import { confirmDialog, notify } from '../../shared/ui.js';
export function init() {
  const button = document.querySelector('[data-property-select]');
  if (!button) return;
  const order = document.body.dataset.order;
  const result = document.querySelector('[data-property-result]');
  function render() {
    const selected = read().propertyChoices?.[order];
    if (!selected) return;
    result.hidden = false;
    result.textContent = `Pilihan utama tersimpan: ${selected.name}. Ini bukan pemesanan unit atau perjanjian sewa.`;
    button.textContent = selected.id === button.dataset.propertySelect ? 'Pilihan utama tersimpan' : 'Ganti pilihan utama';
  }
  button.addEventListener('click', async () => {
    const ok = await confirmDialog({
      title: 'Simpan pilihan kandidat?',
      description: `${button.dataset.propertyName} untuk pesanan #LKQ-2026-${order}. Pilihan hanya disimpan di browser ini; tidak menghubungi pemilik atau mengunci unit.`,
      confirm: 'Simpan pilihan'
    });
    if (!ok) return;
    update(state => {
      state.propertyChoices ??= {};
      state.propertyChoices[order] = {
        id: button.dataset.propertySelect,
        name: button.dataset.propertyName
      };
    });
    render();
    notify('Pilihan kandidat contoh tersimpan.');
  });
  document.querySelector('[data-copy-template]')?.addEventListener('click', async () => {
    const template = document.querySelector('[data-message-template]');
    try {
      await navigator.clipboard.writeText(template.textContent.trim());
      notify('Template disalin. Tinjau sebelum Anda mengirimnya.');
    } catch {
      const selection = window.getSelection();
      const range = document.createRange();
      range.selectNodeContents(template);
      selection.removeAllRanges();
      selection.addRange(range);
      notify('Template dipilih. Gunakan Salin pada perangkat Anda.');
    }
  });
  render();
}
