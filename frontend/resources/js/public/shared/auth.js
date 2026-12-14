import { initForm } from '../../shared/ui.js';
export function auth(kind) {
  const form = document.querySelector('[data-auth-form]');
  if (!form) return;
  const status = form.querySelector('[data-form-status]');
  initForm(form, () => {
    status.hidden = false;
    status.textContent = kind === 'forgot' ? 'Jika email ini terdaftar, tautan pemulihan akan dikirim. Pada pratinjau ini, tidak ada email yang dikirim.' : kind === 'reset' ? 'Formulir valid. Penyimpanan kata sandi akan terhubung setelah backend autentikasi tersedia.' : 'Formulir valid. Autentikasi belum terhubung; gunakan tautan pratinjau role di bawah untuk menjelajahi UI.';
    status.scrollIntoView({
      block: 'nearest',
      behavior: 'smooth'
    });
  });
}
