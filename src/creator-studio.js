import { apiFetch, ApiError } from './api.js';
import { clearToken, getCurrentUser, getToken, logout } from './session.js';

const accessMessage = document.getElementById('accessMessage');
const studioPanel = document.getElementById('studioPanel');
const studioStatus = document.getElementById('studioStatus');
const form = document.getElementById('mediaForm');
const submitButton = form.querySelector('button[type="submit"]');
const cancelEditButton = document.getElementById('cancelEdit');
const coverLabel = document.getElementById('coverLabel');
const mediaList = document.getElementById('creatorMediaList');
const loadMoreButton = document.getElementById('loadMoreMedia');
const mediaPageSize = 8;
let nextMediaPage = 1;
let hasMoreMedia = false;
let isLoadingMedia = false;
let editingMediaId = null;

function showFieldErrors(errors) {
  form.querySelectorAll('[data-field-error]').forEach((element) => {
    element.textContent = '';
  });
  for (const [field, messages] of Object.entries(errors)) {
    const errorElement = Array.from(form.querySelectorAll('[data-field-error]'))
      .find((element) => element.dataset.fieldError === field);
    if (errorElement) errorElement.textContent = messages[0];
  }
}

function safeImageUrl(value) {
  if (typeof value !== 'string' || value.length === 0) return null;
  try {
    const url = new URL(value, window.location.origin);
    return url.protocol === 'http:' || url.protocol === 'https:' ? url.href : null;
  } catch {
    return null;
  }
}

function resetEditor() {
  editingMediaId = null;
  form.reset();
  form.elements.cover.required = true;
  coverLabel.textContent = 'Cover (JPEG, PNG, atau WebP; maksimal 2 MB)';
  submitButton.textContent = 'Tambah media';
  cancelEditButton.hidden = true;
  showFieldErrors({});
}

function beginEditing(item) {
  editingMediaId = item.id;
  form.elements.title.value = item.title;
  form.elements.type.value = item.type;
  form.elements.vibe.value = item.vibe;
  form.elements.rating.value = item.rating ?? '';
  form.elements.release_year.value = item.release_year ?? '';
  form.elements.synopsis.value = item.synopsis ?? '';
  form.elements.cover.value = '';
  form.elements.cover.required = false;
  coverLabel.textContent = 'Cover baru (opsional; JPEG, PNG, atau WebP; maksimal 2 MB)';
  submitButton.textContent = 'Simpan perubahan';
  cancelEditButton.hidden = false;
  showFieldErrors({});
  studioStatus.textContent = `Mengedit "${item.title}". Pilih cover baru bila ingin menggantinya.`;
  form.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function renderMedia(items, append = false) {
  if (!append) mediaList.replaceChildren();
  if (items.length === 0 && !append) {
    const empty = document.createElement('p');
    empty.className = 'text-sm text-mist/70';
    empty.textContent = 'Belum ada media di katalog.';
    mediaList.append(empty);
    return;
  }

  for (const item of items) {
    const card = document.createElement('article');
    card.className = 'flex gap-4 rounded-xl border border-white/10 bg-night p-4';
    const imageUrl = safeImageUrl(item.cover_url);
    if (imageUrl) {
      const image = document.createElement('img');
      image.src = imageUrl;
      image.alt = `Sampul ${item.title}`;
      image.className = 'h-24 w-16 rounded-lg object-cover';
      card.append(image);
    }
    const details = document.createElement('div');
    const title = document.createElement('h3');
    title.className = 'font-bold';
    title.textContent = item.title;
    const metadata = document.createElement('p');
    metadata.className = 'mt-1 text-sm text-mist/70';
    metadata.textContent = `${item.type.replaceAll('_', ' ')} · ${item.vibe}`;
    details.append(title, metadata);
    if (imageUrl) {
      const link = document.createElement('a');
      link.href = imageUrl;
      link.target = '_blank';
      link.rel = 'noopener noreferrer';
      link.className = 'mt-2 inline-block text-sm text-leaf underline';
      link.textContent = 'Buka cover dari API';
      details.append(link);
    }
    const actions = document.createElement('div');
    actions.className = 'mt-3 flex flex-wrap gap-2';
    const editButton = document.createElement('button');
    editButton.type = 'button';
    editButton.className = 'rounded-lg border border-leaf/50 px-3 py-1.5 text-sm font-bold text-leaf hover:bg-leaf hover:text-ink';
    editButton.textContent = 'Edit';
    editButton.setAttribute('aria-label', `Edit ${item.title}`);
    editButton.addEventListener('click', () => beginEditing(item));

    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.className = 'rounded-lg border border-signal/50 px-3 py-1.5 text-sm font-bold text-signal hover:bg-signal hover:text-white disabled:opacity-60';
    deleteButton.textContent = 'Hapus';
    deleteButton.setAttribute('aria-label', `Hapus ${item.title} dari katalog`);
    deleteButton.addEventListener('click', async () => {
      if (!window.confirm(`Hapus "${item.title}" dari katalog?`)) return;

      deleteButton.disabled = true;
      studioStatus.textContent = `Menghapus "${item.title}"...`;
      try {
        await apiFetch(`/creator/studio/media/${item.id}`, { method: 'DELETE' });
        if (editingMediaId === item.id) resetEditor();
        studioStatus.textContent = `Media "${item.title}" berhasil dihapus.`;
        await loadMedia();
      } catch (error) {
        studioStatus.textContent = error.message || 'Media gagal dihapus.';
        deleteButton.disabled = false;
      }
    });
    actions.append(editButton, deleteButton);
    details.append(actions);
    card.append(details);
    mediaList.append(card);
  }
}

async function loadMedia(append = false) {
  if (isLoadingMedia || (append && !hasMoreMedia)) return;

  isLoadingMedia = true;
  const page = append ? nextMediaPage : 1;
  loadMoreButton.hidden = true;
  if (append) {
    loadMoreButton.disabled = true;
    loadMoreButton.textContent = 'Memuat...';
  } else {
    mediaList.replaceChildren();
    const loading = document.createElement('p');
    loading.className = 'text-sm text-mist/70';
    loading.textContent = 'Memuat media...';
    mediaList.append(loading);
  }

  try {
    const response = await apiFetch(`/creator/studio/media?per_page=${mediaPageSize}&page=${page}`);
    if (!Array.isArray(response?.data)) throw new Error('Format daftar media dari API tidak valid.');
    const currentPage = Number(response.meta?.current_page);
    const lastPage = Number(response.meta?.last_page);
    if (!Number.isInteger(currentPage) || !Number.isInteger(lastPage)) {
      throw new Error('Informasi pagination media dari API tidak valid.');
    }

    renderMedia(response.data, append);
    nextMediaPage = currentPage + 1;
    hasMoreMedia = currentPage < lastPage;
    loadMoreButton.hidden = !hasMoreMedia;
  } catch (error) {
    if (append) {
      studioStatus.textContent = `Gagal memuat media lainnya: ${error.message}`;
      loadMoreButton.hidden = !hasMoreMedia;
    } else {
      mediaList.replaceChildren();
      const message = document.createElement('p');
      message.className = 'text-sm text-signal';
      message.textContent = `Gagal memuat media: ${error.message}`;
      mediaList.append(message);
    }
  } finally {
    isLoadingMedia = false;
    loadMoreButton.disabled = false;
    loadMoreButton.textContent = 'Tampilkan lainnya';
  }
}

loadMoreButton.addEventListener('click', () => loadMedia(true));

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  studioStatus.textContent = '';
  showFieldErrors({});

  const isEditing = editingMediaId !== null;
  const cover = form.elements.cover.files[0];
  if (!isEditing && !cover) {
    form.querySelector('[data-field-error="cover"]').textContent = 'Pilih file cover untuk media.';
    return;
  }
  if (cover && cover.size > 2 * 1024 * 1024) {
    form.querySelector('[data-field-error="cover"]').textContent = 'Ukuran cover maksimal 2 MB.';
    return;
  }

  submitButton.disabled = true;
  submitButton.textContent = isEditing ? 'Menyimpan...' : 'Mengunggah...';
  studioStatus.textContent = isEditing ? 'Menyimpan perubahan media...' : 'Mengirim media dan cover...';
  try {
    const body = new FormData(form);
    if (isEditing) body.append('_method', 'PATCH');
    const path = isEditing
      ? `/creator/studio/media/${editingMediaId}`
      : '/creator/studio/media';
    const response = await apiFetch(path, {
      method: 'POST',
      body,
    });
    const resultMessage = isEditing ? 'berhasil diperbarui.' : 'berhasil ditambahkan.';
    resetEditor();
    studioStatus.textContent = `Media "${response.data.title}" ${resultMessage}`;
    await loadMedia();
  } catch (error) {
    if (error instanceof ApiError && Object.keys(error.errors).length > 0) {
      showFieldErrors(error.errors);
    }
    studioStatus.textContent = error.message || 'Media gagal ditambahkan.';
  } finally {
    submitButton.disabled = false;
    submitButton.textContent = editingMediaId === null ? 'Tambah media' : 'Simpan perubahan';
  }
});

cancelEditButton.addEventListener('click', () => {
  resetEditor();
  studioStatus.textContent = 'Edit dibatalkan.';
});

document.querySelectorAll('[data-logout]').forEach((button) => {
  button.addEventListener('click', async () => {
    button.disabled = true;
    studioStatus.textContent = 'Mengakhiri sesi...';
    try {
      await logout();
      window.location.assign('/login.html');
    } catch (error) {
      if (error.status === 401) {
        clearToken();
        window.location.assign('/login.html');
        return;
      }
      studioStatus.textContent = `Logout gagal: ${error.message}`;
      button.disabled = false;
    }
  });
});

async function initializeStudio() {
  if (!getToken()) {
    window.location.replace('/login.html');
    return;
  }

  accessMessage.textContent = 'Memeriksa sesi dan hak akses...';
  accessMessage.hidden = false;
  try {
    const user = await getCurrentUser();
    if (user?.role !== 'creator') {
      accessMessage.textContent = 'Akses ditolak. Creator Studio hanya tersedia untuk akun creator.';
      accessMessage.hidden = false;
      return;
    }
    document.getElementById('studioHeader').hidden = false;
    document.getElementById('creatorName').textContent = `Masuk sebagai ${user.name}`;
    studioPanel.hidden = false;
    accessMessage.hidden = true;
    await loadMedia();
  } catch (error) {
    if (error.status === 401) {
      window.location.replace('/login.html');
      return;
    }
    accessMessage.textContent = `Akses belum dapat diverifikasi: ${error.message}`;
    accessMessage.hidden = false;
  }
}

initializeStudio();
