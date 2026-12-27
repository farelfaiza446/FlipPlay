import { apiFetch, ApiError } from './api.js';

const vibeLabels = {
  'high-energy': '⚡ High Energy',
  melancholy: '🌧️ Melancholy',
  'binge-mode': '🍿 Binge Mode',
  'cozy-escapism': '🍵 Cozy Escapism',
};

function createTextElement(tag, className, text) {
  const element = document.createElement(tag);
  element.className = className;
  element.textContent = text;
  return element;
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

export function initCatalog(getUser) {
  const cardsContainer = document.getElementById('cardsContainer');
  const searchInput = document.getElementById('vibeSearch');
  const clearSearchButton = document.getElementById('clearSearch');
  const auraButtons = document.getElementById('auraButtons');
  const resultsCount = document.getElementById('resultsCount');
  const modal = document.getElementById('vibeModal');
  const modalContent = document.getElementById('modalContent');
  const closeModalButton = document.getElementById('closeModal');

  let mediaList = [];
  let activeVibe = 'all';
  let query = '';

  function displayEmptyState(title, message, retry = false) {
    const state = document.createElement('div');
    state.className = 'col-span-full rounded-2xl border border-white/10 bg-night p-8 text-center';
    state.append(
      createTextElement('h3', 'font-display text-xl font-bold', title),
      createTextElement('p', 'mt-2 text-sm text-mist/70', message),
    );
    if (retry) {
      const button = createTextElement('button', 'mt-5 rounded-full bg-signal px-5 py-2 font-bold text-white', 'Coba lagi');
      button.type = 'button';
      button.addEventListener('click', loadMedia);
      state.append(button);
    }
    cardsContainer.replaceChildren(state);
  }

  function renderModal(media) {
    const content = document.createElement('div');
    content.className = 'grid gap-6 md:grid-cols-3';

    const coverColumn = document.createElement('div');
    coverColumn.className = 'md:col-span-1';
    const coverUrl = safeImageUrl(media.cover_url);
    if (coverUrl) {
      const image = document.createElement('img');
      image.src = coverUrl;
      image.alt = `Sampul ${media.title}`;
      image.className = 'w-full rounded-2xl object-cover';
      coverColumn.append(image);
    } else {
      coverColumn.append(createTextElement('div', 'rounded-2xl bg-ink p-8 text-center text-mist/60', 'Belum ada cover'));
    }

    const details = document.createElement('div');
    details.className = 'flex flex-col justify-between md:col-span-2';
    const title = createTextElement('h2', 'font-display text-2xl font-extrabold sm:text-3xl', media.title);
    const metadata = createTextElement(
      'p',
      'mt-2 text-sm text-leaf',
      `${media.type.replaceAll('_', ' ')} · ${media.vibe}${media.release_year ? ` · ${media.release_year}` : ''}${media.rating !== null ? ` · ★ ${media.rating}/10` : ''}`,
    );
    const synopsisTitle = createTextElement('h3', 'mt-6 text-xs font-bold uppercase tracking-wider text-leaf', 'Sinopsis');
    const synopsis = createTextElement('p', 'mt-2 max-h-56 overflow-y-auto text-sm leading-relaxed text-mist/80', media.synopsis || 'Sinopsis belum tersedia.');
    const status = createTextElement('p', 'mt-3 min-h-5 text-sm text-leaf', '');
    const actions = document.createElement('div');
    actions.className = 'mt-6 flex flex-wrap gap-3 border-t border-white/10 pt-4';

    if (getUser()) {
      const addButton = createTextElement('button', 'rounded-full bg-signal px-5 py-2.5 text-sm font-bold text-white hover:bg-signal/85', 'Tambahkan ke FlipShelf');
      addButton.type = 'button';
      addButton.addEventListener('click', async () => {
        addButton.disabled = true;
        addButton.textContent = 'Menyimpan...';
        status.textContent = '';
        try {
          await apiFetch(`/users/${getUser().id}/collection`, {
            method: 'POST',
            body: { media_id: media.id, status: 'plan_to_consume' },
          });
          addButton.textContent = 'Tersimpan di FlipShelf';
          status.textContent = 'Media berhasil ditambahkan ke koleksi.';
        } catch (error) {
          addButton.disabled = false;
          addButton.textContent = 'Tambahkan ke FlipShelf';
          status.textContent = error instanceof ApiError
            ? Object.values(error.errors).flat()[0] || error.message
            : error.message;
        }
      });
      actions.append(addButton);
    } else {
      const loginLink = document.createElement('a');
      loginLink.href = '/login.html';
      loginLink.className = 'rounded-full bg-signal px-5 py-2.5 text-sm font-bold text-white hover:bg-signal/85';
      loginLink.textContent = 'Masuk untuk menambahkan ke FlipShelf';
      actions.append(loginLink);
    }

    details.append(title, metadata, synopsisTitle, synopsis, status, actions);
    content.append(coverColumn, details);
    modalContent.replaceChildren(content);
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
  }

  function renderCards() {
    const filtered = mediaList.filter((media) => {
      const matchesQuery = media.title.toLowerCase().includes(query);
      const matchesVibe = activeVibe === 'all' || media.vibe.toLowerCase() === activeVibe;
      return matchesQuery && matchesVibe;
    });

    resultsCount.textContent = `Menampilkan ${filtered.length} dari ${mediaList.length} media`;
    cardsContainer.replaceChildren();

    if (filtered.length === 0) {
      displayEmptyState('Media tidak ditemukan', 'Coba kata kunci atau filter vibe yang berbeda.');
      return;
    }

    for (const media of filtered) {
      const card = document.createElement('article');
      card.className = 'overflow-hidden rounded-2xl border border-white/10 bg-night transition hover:-translate-y-1 hover:border-leaf/50';
      const openButton = document.createElement('button');
      openButton.type = 'button';
      openButton.className = 'block w-full text-left';
      openButton.setAttribute('aria-label', `Lihat detail ${media.title}`);
      openButton.addEventListener('click', () => renderModal(media));

      const coverUrl = safeImageUrl(media.cover_url);
      if (coverUrl) {
        const image = document.createElement('img');
        image.src = coverUrl;
        image.alt = `Sampul ${media.title}`;
        image.loading = 'lazy';
        image.className = 'aspect-[3/4] w-full bg-ink object-cover';
        openButton.append(image);
      } else {
        openButton.append(createTextElement('div', 'flex aspect-[3/4] items-center justify-center bg-ink p-5 text-center text-mist/50', 'Cover belum tersedia'));
      }

      const body = document.createElement('div');
      body.className = 'space-y-2 p-5';
      body.append(
        createTextElement('h3', 'line-clamp-2 font-display text-lg font-bold text-mist', media.title),
        createTextElement('p', 'text-xs font-semibold uppercase tracking-wide text-leaf', media.type.replaceAll('_', ' ')),
        createTextElement('p', 'text-xs text-mist/70', media.vibe),
        createTextElement('p', 'line-clamp-3 text-sm text-mist/70', media.synopsis || 'Sinopsis belum tersedia.'),
      );
      if (media.rating !== null) body.append(createTextElement('p', 'text-sm font-bold text-signal', `★ ${media.rating} / 10`));
      openButton.append(body);
      card.append(openButton);
      cardsContainer.append(card);
    }
  }

  async function loadMedia() {
    resultsCount.textContent = 'Memuat katalog...';
    displayEmptyState('Memuat katalog FlipPlay', 'Mengambil data dari API...');
    try {
      const response = await apiFetch('/media', { auth: false });
      if (!Array.isArray(response?.data)) {
        throw new Error('Format respons katalog dari API tidak valid.');
      }
      const lastPage = Number(response.meta?.last_page);
      if (!Number.isInteger(lastPage) || lastPage < 1) {
        throw new Error('Informasi paginasi katalog dari API tidak valid.');
      }

      const catalogItems = [...response.data];
      for (let page = 2; page <= lastPage; page += 1) {
        const nextPage = await apiFetch(`/media?page=${page}`, { auth: false });
        if (!Array.isArray(nextPage?.data)) {
          throw new Error('Format respons halaman katalog dari API tidak valid.');
        }
        catalogItems.push(...nextPage.data);
      }

      mediaList = catalogItems.map((media) => ({
        ...media,
        title: String(media.title || ''),
        type: String(media.type || ''),
        vibe: String(media.vibe || ''),
        synopsis: String(media.synopsis || ''),
        rating: media.rating === null || media.rating === undefined ? null : Number(media.rating),
      }));

      for (const vibe of Object.keys(vibeLabels)) {
        const count = mediaList.filter((media) => media.vibe.toLowerCase() === vibe).length;
        const countElement = auraButtons.querySelector(`[data-aura-count="${vibe}"]`);
        if (countElement) countElement.textContent = String(count);
      }
      const allCount = auraButtons.querySelector('[data-aura-count="all"]');
      if (allCount) allCount.textContent = String(mediaList.length);
      renderCards();
    } catch (error) {
      resultsCount.textContent = 'Katalog gagal dimuat';
      displayEmptyState('Tidak dapat memuat katalog', error.message || 'Periksa server API dan konfigurasi CORS.', true);
    }
  }

  searchInput.addEventListener('input', () => {
    query = searchInput.value.trim().toLowerCase();
    clearSearchButton.classList.toggle('hidden', query.length === 0);
    renderCards();
  });
  clearSearchButton.addEventListener('click', () => {
    searchInput.value = '';
    query = '';
    clearSearchButton.classList.add('hidden');
    searchInput.focus();
    renderCards();
  });
  auraButtons.addEventListener('click', (event) => {
    const button = event.target.closest('button[data-aura]');
    if (!button) return;
    activeVibe = button.dataset.aura;
    auraButtons.querySelectorAll('button[data-aura]').forEach((item) => {
      item.classList.toggle('bg-leaf', item.dataset.aura === activeVibe);
      item.classList.toggle('text-ink', item.dataset.aura === activeVibe);
    });
    renderCards();
  });
  closeModalButton.addEventListener('click', () => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
  });
  modal.addEventListener('click', (event) => {
    if (event.target === modal) closeModalButton.click();
  });
  window.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !modal.classList.contains('hidden')) closeModalButton.click();
  });

  return { reload: loadMedia };
}
