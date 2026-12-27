const configuredApiUrl = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000/api';
export const API_BASE_URL = configuredApiUrl.replace(/\/+$/, '');

export class ApiError extends Error {
  constructor(message, status, errors = {}) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
    this.errors = errors;
  }
}

export async function apiFetch(path, options = {}) {
  const { auth = true, ...fetchOptions } = options;
  const headers = new Headers(fetchOptions.headers || {});
  headers.set('Accept', 'application/json');

  if (auth) {
    const token = localStorage.getItem('flipplay.access_token');
    if (token) headers.set('Authorization', `Bearer ${token}`);
  }

  if (fetchOptions.body !== undefined && !(fetchOptions.body instanceof FormData)) {
    headers.set('Content-Type', 'application/json');
    fetchOptions.body = JSON.stringify(fetchOptions.body);
  }

  const response = await fetch(`${API_BASE_URL}/${path.replace(/^\/+/, '')}`, {
    ...fetchOptions,
    headers,
  });
  const contentType = response.headers.get('content-type') || '';
  const result = contentType.includes('application/json')
    ? await response.json()
    : null;

  if (!response.ok) {
    throw new ApiError(
      result?.message || `Permintaan gagal (HTTP ${response.status}).`,
      response.status,
      result?.errors || {},
    );
  }

  return result;
}
