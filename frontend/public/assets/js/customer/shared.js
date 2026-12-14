import { read, update } from '../shared/store.js';
import { confirmDialog, notify } from '../shared/ui.js';
import { renderRequests } from '../shared/requests.js';
export function surveyChecklist() {
  const scope = document.querySelector('[data-survey-checklist]');
  if (!scope) return;
  const order = document.body.dataset.order;
  const key = `${order}-${document.body.dataset.page}`;
  const checks = [...scope.querySelectorAll('input[type=checkbox]')];
  const saved = read().surveyChecks?.[key] || [];
  checks.forEach(input => input.checked = saved.includes(input.value));
  function render() {
    const count = checks.filter(input => input.checked).length;
    const progress = document.querySelector('[data-checklist-progress]');
    const label = document.querySelector('[data-checklist-count]');
    if (progress) {
      progress.max = checks.length;
      progress.value = count;
    }
    if (label) label.textContent = `${count} dari ${checks.length} selesai`;
  }
  checks.forEach(input => input.addEventListener('change', () => {
    update(state => {
      state.surveyChecks ??= {};
      state.surveyChecks[key] = checks.filter(check => check.checked).map(check => check.value);
    });
    render();
  }));
  render();
}
export function serviceForm() {
  const form = document.querySelector('[data-service-form]');
  if (!form) return;
  const result = form.querySelector('[data-service-result]');
  const order = document.body.dataset.order;
  const kind = form.dataset.serviceKind;
  function status(message) {
    result.hidden = false;
    result.textContent = message;
  }
  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (!form.reportValidity()) return;
    const data = new FormData(form);
    const units = data.getAll('units[]');
    const evidence = data.get('evidence');
    if (form.hasAttribute('data-replacement-form')) {
      if (!units.length) {
        status('Tandai minimal satu kandidat yang perlu diverifikasi ketersediaannya.');
        return;
      }
      if (!(evidence instanceof File) || !['image/jpeg', 'image/png', 'application/pdf'].includes(evidence.type) || evidence.size > 10 * 1024 * 1024 || evidence.size === 0) {
        status('Pilih bukti JPG, PNG, atau PDF yang tidak kosong, maksimal 10 MB.');
        return;
      }
    }
    const pending = read().requests.find(request => request.order === order && request.kind === kind && request.status === 'Menunggu peninjauan admin');
    if (pending) {
      status('Permintaan sejenis sudah tercatat dan menunggu peninjauan. Hak layanan belum otomatis terpakai.');
      return;
    }
    const reason = `${data.get('reason')} — ${data.get('note')}`;
    const ok = await confirmDialog({
      title: 'Kirim permintaan peninjauan contoh?',
      description: `Pesanan #LKQ-2026-${order}. ${reason}. Permintaan disimpan lokal dan belum berarti disetujui atau mengubah hak.`,
      confirm: 'Simpan permintaan contoh'
    });
    if (!ok) return;
    update(state => state.requests.push({
      id: Date.now(),
      order,
      kind,
      reason,
      units,
      evidence: evidence instanceof File ? {
        name: evidence.name,
        type: evidence.type,
        size: evidence.size
      } : null,
      status: 'Menunggu peninjauan admin'
    }));
    renderRequests();
    status('Permintaan contoh tercatat: menunggu peninjauan admin. Tidak ada dana yang diproses dan hak belum terpakai.');
    notify('Permintaan contoh tersimpan di browser ini.');
  });
}
