import { ApiError } from './api.js';
import { initCatalog } from './catalog.js';
import { clearToken, getCurrentUser, getToken, logout } from './session.js';

let currentUser = null;
const catalog = initCatalog(() => currentUser);
catalog.reload();

function updateNavigation(user) {
  document.querySelectorAll('[data-guest-only]').forEach((element) => {
    element.hidden = Boolean(user);
  });
  document.querySelectorAll('[data-auth-only]').forEach((element) => {
    element.hidden = !user;
  });
  document.querySelectorAll('[data-creator-only]').forEach((element) => {
    element.hidden = user?.role !== 'creator';
  });
  const greeting = document.getElementById('userGreeting');
  if (greeting && user) greeting.textContent = `Halo, ${user.name}`;
}

function setupMobileMenu() {
  const button = document.getElementById('menuBtn');
  const menu = document.getElementById('mobileMenu');
  button.addEventListener('click', () => {
    const isOpen = menu.classList.toggle('hidden') === false;
    button.setAttribute('aria-expanded', String(isOpen));
  });
  menu.addEventListener('click', (event) => {
    if (event.target.closest('a')) {
      menu.classList.add('hidden');
      button.setAttribute('aria-expanded', 'false');
    }
  });
}

function setupLogout() {
  document.querySelectorAll('[data-logout]').forEach((button) => {
    button.addEventListener('click', async () => {
      const status = document.getElementById('sessionStatus');
      button.disabled = true;
      if (status) status.textContent = 'Mengakhiri sesi...';
      try {
        await logout();
        window.location.assign('/login.html');
      } catch (error) {
        if (error.status === 401) {
          clearToken();
          window.location.assign('/login.html');
          return;
        }
        if (status) status.textContent = `Logout gagal: ${error.message}`;
        button.disabled = false;
      }
    });
  });
}

async function initializeSession() {
  updateNavigation(null);
  if (!getToken()) return;

  const status = document.getElementById('sessionStatus');
  if (status) status.textContent = 'Memeriksa sesi...';
  try {
    currentUser = await getCurrentUser();
    updateNavigation(currentUser);
    if (status) status.textContent = '';
  } catch (error) {
    if (error instanceof ApiError && error.status === 401) {
      updateNavigation(null);
      if (status) status.textContent = 'Sesi berakhir. Silakan masuk kembali.';
      return;
    }
    if (status) status.textContent = `Sesi belum dapat diverifikasi: ${error.message}`;
  }
}

setupMobileMenu();
setupLogout();
initializeSession();
