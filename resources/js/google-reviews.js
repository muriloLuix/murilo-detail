/**
 * Avaliações Google — fetch seguro (textContent), com fallback visual.
 */

function escapeText(value) {
  return String(value ?? '');
}

function starsHtml(rating) {
  const full = Math.round(Number(rating) || 0);
  let html = '';
  for (let i = 1; i <= 5; i += 1) {
    html += `<i class="fa-${i <= full ? 'solid' : 'regular'} fa-star" aria-hidden="true"></i>`;
  }
  return html;
}

function createReviewCard(review) {
  const article = document.createElement('article');
  article.className =
    'md-card flex flex-col p-5 sm:p-6';
  article.setAttribute('role', 'listitem');

  const header = document.createElement('div');
  header.className = 'flex items-center gap-3';

  if (review.authorPhoto) {
    const img = document.createElement('img');
    img.src = review.authorPhoto;
    img.alt = '';
    img.width = 40;
    img.height = 40;
    img.loading = 'lazy';
    img.decoding = 'async';
    img.className = 'h-10 w-10 rounded-full object-cover';
    img.referrerPolicy = 'no-referrer';
    header.appendChild(img);
  } else {
    const avatar = document.createElement('span');
    avatar.className =
      'flex h-10 w-10 items-center justify-center rounded-full bg-md-gold-soft text-sm font-semibold text-md-gold-dark';
    avatar.textContent = (review.author || 'C').charAt(0).toUpperCase();
    avatar.setAttribute('aria-hidden', 'true');
    header.appendChild(avatar);
  }

  const meta = document.createElement('div');
  meta.className = 'min-w-0';

  const name = document.createElement('p');
  name.className = 'truncate font-semibold text-md-text';
  name.textContent = escapeText(review.author || 'Cliente Google');

  const date = document.createElement('p');
  date.className = 'text-xs text-md-text-muted';
  date.textContent = escapeText(review.relativeDate || '');

  meta.appendChild(name);
  meta.appendChild(date);
  header.appendChild(meta);
  article.appendChild(header);

  if (review.rating != null) {
    const ratingWrap = document.createElement('div');
    ratingWrap.className = 'mt-3 flex items-center gap-2 text-md-gold-dark';
    ratingWrap.innerHTML = starsHtml(review.rating);
    const sr = document.createElement('span');
    sr.className = 'sr-only';
    sr.textContent = `${review.rating} de 5 estrelas`;
    ratingWrap.appendChild(sr);
    article.appendChild(ratingWrap);
  }

  const text = String(review.text || '').trim();
  if (text) {
    const p = document.createElement('p');
    p.className = 'mt-3 text-sm leading-relaxed text-md-text-secondary';
    const truncated = text.length > 220;
    p.textContent = truncated ? `${text.slice(0, 220).trim()}…` : text;
    article.appendChild(p);

    if (truncated) {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className =
        'mt-3 text-left text-sm font-semibold text-md-gold-dark underline-offset-2 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50';
      btn.textContent = 'Ler avaliação completa';
      btn.addEventListener('click', () => {
        p.textContent = text;
        btn.remove();
      });
      article.appendChild(btn);
    }
  }

  return article;
}

export function initGoogleReviews() {
  const root = document.querySelector('[data-google-reviews]');
  if (!root) return;

  const endpoint = root.dataset.endpoint;
  const mapsUrl = root.dataset.mapsUrl || '';
  const loading = root.querySelector('[data-reviews-loading]');
  const summary = root.querySelector('[data-reviews-summary]');
  const list = root.querySelector('[data-reviews-list]');
  const fallback = root.querySelector('[data-reviews-fallback]');
  const cta = root.querySelector('[data-reviews-cta]');

  const showFallbackOnly = () => {
    loading?.setAttribute('hidden', '');
    summary?.classList.add('hidden');
    list?.classList.add('hidden');
    if (mapsUrl) {
      fallback?.classList.remove('hidden');
      const link = root.querySelector('[data-reviews-maps-link]');
      if (link) {
        link.hidden = false;
        link.href = mapsUrl;
      }
    } else {
      root.hidden = true;
    }
  };

  const render = (data) => {
    loading?.setAttribute('hidden', '');
    const reviews = Array.isArray(data?.reviews) ? data.reviews.slice(0, 6) : [];
    const url = data?.googleMapsUrl || mapsUrl;

    if (reviews.length === 0) {
      if (url) {
        fallback?.classList.remove('hidden');
        const link = root.querySelector('[data-reviews-maps-link]');
        if (link) {
          link.hidden = false;
          link.href = url;
        }
      } else {
        root.hidden = true;
      }
      return;
    }

    if (summary && data.rating != null) {
      summary.classList.remove('hidden');
      const ratingEl = root.querySelector('[data-reviews-rating]');
      const starsEl = root.querySelector('[data-reviews-stars]');
      const countEl = root.querySelector('[data-reviews-count]');
      const srEl = root.querySelector('[data-reviews-rating-sr]');
      if (ratingEl) ratingEl.textContent = Number(data.rating).toFixed(1).replace('.', ',');
      if (starsEl) starsEl.innerHTML = starsHtml(data.rating);
      if (srEl) srEl.textContent = `${data.rating} de 5 estrelas`;
      if (countEl) {
        countEl.textContent =
          data.reviewCount != null ? `${data.reviewCount} avaliações` : 'Avaliações';
      }
    }

    if (list) {
      list.classList.remove('hidden');
      list.replaceChildren(...reviews.map(createReviewCard));
    }

    if (url && cta) {
      cta.classList.remove('hidden');
      const ctaLink = root.querySelector('[data-reviews-maps-cta]');
      if (ctaLink) {
        ctaLink.hidden = false;
        ctaLink.href = url;
      }
    }
  };

  loading?.removeAttribute('hidden');

  fetch(endpoint, { headers: { Accept: 'application/json' } })
    .then((res) => {
      if (!res.ok) throw new Error('reviews_http');
      return res.json();
    })
    .then(render)
    .catch(showFallbackOnly);
}
