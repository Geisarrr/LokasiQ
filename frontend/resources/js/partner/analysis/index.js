import { read, update } from '../../shared/store.js';
import { notify, confirmDialog } from '../../shared/ui.js';
import { chat } from '../../shared/chat.js';
import { support } from '../../shared/requests.js';
function initializeAnalysis() {
  const inputs = [...document.querySelectorAll('[data-weight]')];
  const saved = read().weights;
  inputs.forEach((input, i) => input.value = saved[i] ?? input.value);
  function recalc() {
    const weights = inputs.map(i => Number(i.value));
    const total = weights.reduce((a, b) => a + b, 0);
    const valid = weights.every(w => Number.isFinite(w) && w >= 0 && w <= 100) && Math.abs(total - 100) < .001;
    document.querySelector('[data-weight-total]').textContent = total + '%';
    const note = document.querySelector('[data-weight-validation]');
    note.textContent = valid ? 'Total 100% · konfigurasi bobot valid.' : 'Total bobot harus tepat 100%, tanpa nilai negatif.';
    note.className = 'notice ' + (valid ? 'success' : 'danger');
    document.querySelector('[data-publish]').disabled = !valid;
    document.querySelectorAll('[data-score-values]').forEach(row => {
      const values = JSON.parse(row.dataset.scoreValues);
      row.querySelector('[data-calculated-score]').textContent = valid ? values.reduce((sum, v, i) => sum + v * weights[i] / 100, 0).toLocaleString('id-ID', {
        minimumFractionDigits: 1,
        maximumFractionDigits: 1
      }) + ' / 100' : 'Bobot belum valid';
    });
    return valid;
  }
  inputs.forEach(input => input.addEventListener('input', () => {
    recalc();
    document.querySelector('[name=reviewed]').checked = false;
  }));
  document.querySelector('[data-save-weights]')?.addEventListener('click', () => {
    if (!recalc()) {
      notify('Perbaiki bobot sebelum menyimpan.');
      return;
    }
    update(s => s.weights = inputs.map(i => Number(i.value)));
    notify('Bobot contoh tersimpan.');
  });
  document.querySelector('[data-publish]')?.addEventListener('click', async () => {
    if (!recalc()) return;
    const reviewed = document.querySelector('[name=reviewed]');
    if (!reviewed.checked) {
      notify('Tinjau data terbaru dan centang konfirmasi review.');
      reviewed.focus();
      return;
    }
    const result = await confirmDialog({
      title: 'Terbitkan laporan versi 1?',
      description: 'Sela Kedua · 2 kandidat memenuhi syarat dan bobot berjumlah 100%. Penerbitan ini adalah simulasi lokal oleh mitra aktif.',
      confirm: 'Terbitkan contoh laporan'
    });
    if (result) {
      update(s => s.published = true);
      document.querySelector('[data-publish-result]').hidden = false;
      notify('Laporan contoh ditandai terbit.');
    }
  });
  if (read().published) document.querySelector('[data-publish-result]').hidden = false;
  recalc();
  chat('admin-partner');
}
export function init() {
  initializeAnalysis();
  support();
}
