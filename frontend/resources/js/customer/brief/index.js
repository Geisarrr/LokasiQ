import { read, update } from '../../shared/store.js';
import { notify, confirmDialog } from '../../shared/ui.js';
export function init() {
  const form = document.querySelector('[data-brief]');
  const saved = read().draft;
  for (const [name, value] of Object.entries(saved)) {
    const field = form.elements.namedItem(name);
    if (field && typeof value === 'string') field.value = value;
  }
  let step = 0;
  const sections = [...form.querySelectorAll('[data-step-panel]')];
  function show() {
    sections.forEach((el, i) => el.hidden = i !== step);
    form.querySelectorAll('[data-step-label]').forEach((el, i) => {
      el.classList.toggle('active', i === step);
      el.classList.toggle('done', i < step);
    });
    form.querySelector('[data-prev]').hidden = step === 0;
    form.querySelector('[data-next]').textContent = step === sections.length - 1 ? 'Tinjau paket' : 'Lanjutkan';
    if (step === 2) {
      const target = form.querySelector('[data-brief-summary]');
      target.textContent = [form.elements.plan.value, form.elements.concept.value, form.elements.city.value, 'Sewa maksimal Rp' + Number(form.elements.budget.value || 0).toLocaleString('id-ID') + ' / tahun', form.elements.size.value + ' m²'].join(' · ');
    }
  }
  function save() {
    const values = Object.fromEntries(new FormData(form));
    update(s => s.draft = values);
    notify('Draf tersimpan di browser ini.');
  }
  form.querySelector('[data-save-draft]').addEventListener('click', save);
  form.querySelector('[data-prev]').addEventListener('click', () => {
    step = Math.max(0, step - 1);
    show();
  });
  form.addEventListener('submit', e => {
    e.preventDefault();
    for (const input of sections[step].querySelectorAll('input,select,textarea')) if (!input.reportValidity()) return;
    save();
    if (step === sections.length - 1) {
      location.href = '/pelanggan/checkout/104';
      return;
    }
    step++;
    show();
  });
  show();
}
