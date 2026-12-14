import { read, update } from './store.js';
import { notify, confirmDialog, initForm } from './ui.js';
export function profile() {
  const role = document.body.dataset.role,
    form = document.querySelector('[data-profile]');
  if (!form) return;
  const saved = read().profiles[role] || {};
  for (const [name, value] of Object.entries(saved)) {
    const field = form.elements.namedItem(name);
    if (field && typeof value === 'string') field.value = value;
  }
  initForm(form, data => {
    const values = Object.fromEntries(data);
    update(s => s.profiles[role] = values);
    notify('Profil contoh tersimpan di browser ini.');
  });
  document.querySelector('[data-change-password]')?.addEventListener('click', () => confirmDialog({
    title: 'Pengaturan keamanan',
    description: 'Penggantian kata sandi dan pengakhiran sesi akan dihubungkan ke autentikasi Laravel. Jangan masukkan kata sandi asli pada pratinjau.',
    confirm: 'Saya mengerti'
  }));
}
