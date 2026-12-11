/* Home marquee: replaces the static list with the active technologies
   from the database (admin → Technologies). Keeps the static list if the
   API is unavailable. Icons are decorative (the name is written next to
   them), so alt="" + aria-hidden. */
(function () {
  const marqueeTrack = document.getElementById('tech-marquee-track');
  if (!marqueeTrack) return;

  function escapeText(value) {
    return String(value ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function resolveLogoSource(value) {
    if (!value) return '';
    if (/^https?:\/\//i.test(value)) return value;
    return `./${String(value).replace(/^\//, '')}`;
  }

  function renderTechs(items) {
    if (!Array.isArray(items) || !items.length) return;

    marqueeTrack.innerHTML = items
      .map((item) => {
        const logo = resolveLogoSource(item.logo_url || item.logo_path || '');
        const image = logo ? `<img src="${escapeText(logo)}" alt="" aria-hidden="true" width="22" height="22" loading="lazy" />` : '';
        return `<li class="marquee-item">${image}${escapeText(item.name)}</li>`;
      })
      .join('');

    if (typeof duplicateMarquee === 'function') {
      duplicateMarquee(marqueeTrack);
    }
  }

  fetch('./api/technologies.php', { headers: { Accept: 'application/json' } })
    .then((response) => {
      if (!response.ok) throw new Error('Failed to load technologies');
      return response.json();
    })
    .then(renderTechs)
    .catch(() => {
      // Keep the static list if no DB-driven data exists.
    });
})();
