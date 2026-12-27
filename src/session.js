import { apiFetch } from './api.js';

const TOKEN_KEY = 'flipplay.access_token';

export function getToken() {
  return localStorage.getItem(TOKEN_KEY);
}

export function saveToken(token) {
  if (typeof token !== 'string' || token.length === 0) {
    throw new Error('Respons API tidak menyertakan access_token yang valid.');
  }
  localStorage.setItem(TOKEN_KEY, token);
}

export function clearToken() {
  localStorage.removeItem(TOKEN_KEY);
}

export async function getCurrentUser() {
  if (!getToken()) return null;

  try {
    const response = await apiFetch('/me');
    if (!response?.data?.id || !response.data.role) {
      throw new Error('Respons profil dari API tidak memiliki data user yang valid.');
    }
    return response.data;
  } catch (error) {
    if (error.status === 401) clearToken();
    throw error;
  }
}

export async function logout() {
  await apiFetch('/auth/logout', { method: 'POST' });
  clearToken();
}
