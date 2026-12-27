import { apiFetch, ApiError } from './api.js';
import { saveToken } from './session.js';

const form = document.querySelector('[data-auth-form]');
const mode = form.dataset.authForm;
const status = document.getElementById('authStatus');
const submitButton = form.querySelector('button[type="submit"]');

function clearErrors() {
  form.querySelectorAll('[data-field-error]').forEach((element) => {
    element.textContent = '';
  });
  status.textContent = '';
}

function showErrors(errors) {
  for (const [field, messages] of Object.entries(errors)) {
    const errorElement = Array.from(form.querySelectorAll('[data-field-error]'))
      .find((element) => element.dataset.fieldError === field);
    if (errorElement) errorElement.textContent = messages[0];
  }
}

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  clearErrors();
  submitButton.disabled = true;
  submitButton.textContent = mode === 'login' ? 'Memeriksa...' : 'Mendaftarkan...';
  status.textContent = mode === 'login' ? 'Sedang masuk...' : 'Sedang membuat akun...';

  const formData = new FormData(form);
  const body = Object.fromEntries(formData.entries());

  try {
    const response = await apiFetch(`/auth/${mode === 'login' ? 'login' : 'register'}`, {
      method: 'POST',
      auth: false,
      body,
    });
    saveToken(response?.access_token);
    status.textContent = 'Berhasil. Membuka FlipPlay...';
    window.location.assign('/index.html');
  } catch (error) {
    if (error instanceof ApiError && Object.keys(error.errors).length > 0) {
      showErrors(error.errors);
      status.textContent = error.message;
    } else {
      status.textContent = error.message || 'Permintaan gagal. Coba lagi.';
    }
    submitButton.disabled = false;
    submitButton.textContent = mode === 'login' ? 'Masuk' : 'Buat akun';
  }
});
