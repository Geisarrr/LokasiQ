import { enterPanel } from './motion.js';
export function notify(message) {
  const toast = document.querySelector('.toast');
  if (!toast) return;
  toast.querySelector('span').textContent = message;
  toast.hidden = false;
  clearTimeout(notify.timer);
  notify.timer = setTimeout(() => toast.hidden = true, 5500);
}
export function confirmDialog({
  title,
  description,
  confirm = 'Konfirmasi',
  fields = []
}) {
  const dialog = document.getElementById('action-dialog');
  const holder = dialog.querySelector('#dialog-fields');
  holder.replaceChildren();
  dialog.querySelector('#dialog-title').textContent = title;
  dialog.querySelector('#dialog-description').textContent = description;
  dialog.querySelector('[data-dialog-confirm]').textContent = confirm;
  for (const field of fields) {
    const wrap = document.createElement('div');
    wrap.className = 'field';
    const label = document.createElement('label');
    label.htmlFor = 'dialog-' + field.name;
    label.textContent = field.label;
    const input = document.createElement(field.type === 'textarea' ? 'textarea' : 'input');
    input.id = label.htmlFor;
    input.name = field.name;
    input.type = field.type || 'text';
    input.required = field.required !== false;
    if (field.min) input.min = field.min;
    input.value = field.value || '';
    wrap.append(label, input);
    holder.append(wrap);
  }
  return new Promise(resolve => {
    const yes = dialog.querySelector('[data-dialog-confirm]');
    const cancel = dialog.querySelector('[data-dialog-cancel]');
    let settled = false;
    function finish(value) {
      if (settled) return;
      settled = true;
      yes.removeEventListener('click', submit);
      cancel.removeEventListener('click', dismiss);
      dialog.removeEventListener('close', dismiss);
      dialog.close();
      resolve(value);
    }
    function dismiss() {
      finish(null);
    }
    function submit() {
      const inputs = [...holder.querySelectorAll('input,textarea')];
      if (inputs.some(i => !i.reportValidity())) return;
      finish(Object.fromEntries(inputs.map(i => [i.name, i.value.trim()])));
    }
    yes.addEventListener('click', submit);
    cancel.addEventListener('click', dismiss);
    dialog.addEventListener('close', dismiss);
    dialog.showModal();
  });
}
export function initTabs() {
  document.querySelectorAll('[data-tab-group]').forEach(group => {
    const buttons = [...group.querySelectorAll('[role=tab]')];
    function activate(button, animate = false) {
      buttons.forEach(b => {
        const selected = b === button;
        b.setAttribute('aria-selected', String(selected));
        b.tabIndex = selected ? 0 : -1;
        const panel = document.getElementById(b.getAttribute('aria-controls'));
        if (panel) {
          panel.hidden = !selected;
          if (selected && animate) enterPanel(panel);
        }
      });
    }
    buttons.forEach(b => {
      b.addEventListener('click', () => activate(b, true));
      b.addEventListener('keydown', e => {
        let next = null;
        const index = buttons.indexOf(b);
        if (e.key === 'ArrowRight') next = buttons[(index + 1) % buttons.length];
        if (e.key === 'ArrowLeft') next = buttons[(index - 1 + buttons.length) % buttons.length];
        if (e.key === 'Home') next = buttons[0];
        if (e.key === 'End') next = buttons.at(-1);
        if (next) {
          e.preventDefault();
          activate(next, true);
          next.focus();
        }
      });
    });
    const requested = new URLSearchParams(location.search).get('tab');
    const first = buttons.find(b => b.dataset.tab === requested) || buttons.find(b => b.getAttribute('aria-selected') === 'true') || buttons[0];
    if (first) activate(first);
  });
}
export function initFilters() {
  document.querySelectorAll('[data-filter-list]').forEach(scope => {
    const search = scope.querySelector('[data-search]'),
      status = scope.querySelector('[data-status-filter]'),
      rows = [...scope.querySelectorAll('[data-filter-row]')],
      empty = scope.querySelector('[data-filter-empty]'),
      count = scope.querySelector('[data-filter-count]');
    function run() {
      const term = (search?.value || '').toLocaleLowerCase('id');
      const choice = status?.value || '';
      let shown = 0;
      for (const row of rows) {
        row.hidden = !(row.textContent.toLocaleLowerCase('id').includes(term) && (!choice || row.dataset.status === choice));
        if (!row.hidden) shown++;
      }
      if (empty) empty.hidden = shown !== 0;
      if (count) count.textContent = shown + ' dari ' + rows.length + ' data contoh';
    }
    search?.addEventListener('input', run);
    status?.addEventListener('change', run);
    scope.querySelector('[data-reset-filter]')?.addEventListener('click', () => {
      if (search) search.value = '';
      if (status) status.value = '';
      run();
    });
    run();
  });
}
export function initForm(form, onSubmit) {
  if (!form) return;
  form.addEventListener('submit', async e => {
    e.preventDefault();
    let valid = true;
    form.querySelectorAll('input,select,textarea').forEach(input => {
      const error = form.querySelector('[data-error-for="' + input.name + '"]');
      input.setAttribute('aria-invalid', String(!input.checkValidity()));
      if (error) error.textContent = input.validationMessage;
      if (!input.checkValidity()) valid = false;
    });
    const confirmation = form.querySelector('[name=password_confirmation]'),
      password = form.querySelector('[name=password]');
    if (confirmation && password && confirmation.value !== password.value) {
      confirmation.setCustomValidity('Konfirmasi kata sandi belum sama.');
      confirmation.setAttribute('aria-invalid', 'true');
      valid = false;
    }
    if (!valid) {
      form.querySelector(':invalid')?.reportValidity();
      return;
    }
    await onSubmit(new FormData(form), form);
  });
  form.querySelector('[name=password_confirmation]')?.addEventListener('input', e => e.target.setCustomValidity(''));
}
