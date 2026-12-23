export function auth() {
  const form = document.querySelector('[data-auth-form]');
  if (!form) return;

  const password = form.querySelector('[name=password]');
  const confirmation = form.querySelector('[name=password_confirmation]');

  confirmation?.addEventListener('input', () => {
    confirmation.setCustomValidity('');
  });

  form.addEventListener('submit', e => {
    let valid = true;

    if (confirmation && password) {
      confirmation.setCustomValidity(
        confirmation.value !== password.value ? 'Konfirmasi kata sandi belum sama.' : ''
      );
    }

    form.querySelectorAll('input,select,textarea').forEach(input => {
      if (input.type === 'hidden') return;
      const error = form.querySelector('[data-error-for="' + input.name + '"]');
      const isFieldValid = input.checkValidity();
      input.setAttribute('aria-invalid', String(!isFieldValid));
      if (error) error.textContent = isFieldValid ? '' : input.validationMessage;
      if (!isFieldValid) valid = false;
    });

    if (!valid) {
      e.preventDefault();
      form.querySelector(':invalid')?.reportValidity();
    }
  });
}
