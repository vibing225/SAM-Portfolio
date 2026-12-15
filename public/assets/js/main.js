/* ===========================================================
   Alpha Moussa Sow — Main interactivity
   Nav toggle, scroll-reveal (IntersectionObserver), marquee
   duplication for seamless infinite loop, filter tabs.
   Respects prefers-reduced-motion throughout.
   =========================================================== */

function syncNavState() {
  // Each page declares <body data-page="home|about|projects|contact">.
  const page = document.body.dataset.page || '';

  document.querySelectorAll('.nav-link, .bottom-nav-item').forEach((link) => {
    const isActive = page !== '' && link.dataset.nav === page;
    link.classList.toggle('active', isActive);
    if (isActive) {
      link.setAttribute('aria-current', 'page');
    } else {
      link.removeAttribute('aria-current');
    }
  });
}

function escapeHtml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/\"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

/* Second copy of the marquee items only exists for the seamless loop:
   hidden from screen readers. Shared with js/techs.js. */
function duplicateMarquee(track) {
  Array.from(track.children).forEach((item) => {
    const clone = item.cloneNode(true);
    clone.setAttribute('aria-hidden', 'true');
    clone.classList.add('marquee-clone');
    track.appendChild(clone);
  });
  track.dataset.cloned = 'true';
}

function setupRevealObserver() {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const revealEls = document.querySelectorAll('.reveal');

  if (reduceMotion || !('IntersectionObserver' in window)) {
    revealEls.forEach((el) => el.classList.add('is-visible'));
    return;
  }

  // Anything already on screen (or above it, e.g. after an anchor jump) shows at once.
  revealEls.forEach((el) => {
    if (el.getBoundingClientRect().top < window.innerHeight) el.classList.add('is-visible');
  });
  document.documentElement.classList.add('js-reveal');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      const delay = entry.target.getAttribute('data-reveal-delay');
      if (delay) entry.target.style.transitionDelay = `${delay}ms`;
      entry.target.classList.add('is-visible');
      observer.unobserve(entry.target);
    });
  }, { threshold: 0, rootMargin: '0px 0px -40px 0px' });

  revealEls.forEach((el) => { if (!el.classList.contains('is-visible')) observer.observe(el); });
}

/* Sticky nav gets a stronger background once the page is scrolled. */
function setupNavScroll() {
  const nav = document.querySelector('.site-nav');
  if (!nav || nav.dataset.scrollBound) return;
  nav.dataset.scrollBound = 'true';
  const update = () => nav.classList.toggle('is-scrolled', window.scrollY > 10);
  update();
  window.addEventListener('scroll', update, { passive: true });
}

/* Method steps: draw the connecting line when the list scrolls into view. */
function setupMethodLine() {
  const steps = document.querySelectorAll('.method-steps');
  if (!steps.length) return;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduceMotion || !('IntersectionObserver' in window)) {
    steps.forEach((el) => el.classList.add('is-drawn'));
    return;
  }
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-drawn');
      observer.unobserve(entry.target);
    });
  }, { threshold: 0.3 });
  steps.forEach((el) => observer.observe(el));
}

/* Bilingual text: both versions are rendered, CSS shows the active language. */
function biText(value) {
  const fr = (value && value.fr) || '';
  const en = (value && value.en) || '';
  if (!en || en === fr) return escapeHtml(fr);
  return `<span class="i18n-fr" lang="fr">${escapeHtml(fr)}</span><span class="i18n-en" lang="en">${escapeHtml(en)}</span>`;
}

function biKey(key) {
  const dict = window.SAMI18N ? window.SAMI18N.dict : null;
  if (!dict) return '';
  return biText({ fr: dict.fr[key], en: dict.en[key] });
}

function renderFeaturedProjects() {
  const section = document.querySelector('#featured-section');
  const container = document.querySelector('#featured-projects');
  if (!section || !container || container.dataset.loaded) return;
  container.dataset.loaded = 'true';

  const hideSection = () => { section.hidden = true; };

  fetch('api/projects.php?featured=1&limit=3', { headers: { Accept: 'application/json' } })
    .then((response) => {
      if (!response.ok) throw new Error('Failed to load featured projects');
      return response.json();
    })
    .then((payload) => {
      const projects = Array.isArray(payload.projects) ? payload.projects.slice(0, 3) : [];
      if (!projects.length) {
        hideSection();
        return;
      }

      container.innerHTML = projects.map((project, index) => {
        const techs = String(project.technologies || '')
          .split(',')
          .map((item) => item.trim())
          .filter(Boolean)
          .slice(0, 4);

        const isExternal = /^https?:\/\//i.test(project.project_url || '');
        const link = isExternal ? project.project_url : 'projects/index.php';

        const image = project.image_path
          ? `<img src="${escapeHtml(project.image_path)}" alt="" loading="lazy">`
          : `<div class="ph-cover" aria-hidden="true"><span class="ph-dots"><i></i><i></i><i></i></span><span class="ph-title">${escapeHtml((project.title && project.title.fr) || '')}</span>${techs.length ? `<span class="ph-stack">${escapeHtml(techs.slice(0, 3).join(' · '))}</span>` : ''}</div>`;


        return `
          <article class="story-card project-card reveal reveal-up" data-reveal-delay="${index * 100}">
            <div class="project-image">${image}</div>
            <div class="project-meta">
              <span class="eyebrow">${biText(project.category_label)}</span>
              <span class="status-badge status-${escapeHtml(project.project_status)}">${biText(project.project_status_label)}</span>
            </div>
            <h3 class="project-title">${biText(project.title)}</h3>
            <p class="text-dim project-summary">${biText(project.short_description)}</p>
            ${techs.length ? `<ul class="technology-pills" aria-label="Technologies">${techs.map((tech) => `<li class="technology-pill">${escapeHtml(tech)}</li>`).join('')}</ul>` : ''}
            <div class="project-card-actions">
              <a class="btn btn-primary" href="${escapeHtml(link)}"${isExternal ? ' target="_blank" rel="noopener noreferrer"' : ''}>${biKey(isExternal ? 'project.visit' : 'project.details')}</a>
            </div>
          </article>
        `;
      }).join('');

      section.hidden = false;
      setupRevealObserver();
    })
    .catch((error) => {
      console.error('Featured projects error:', error);
      hideSection();
    });
}

function initSite() {
  if (document.body.dataset.siteInitialized === 'true') return;
  document.body.dataset.siteInitialized = 'true';

  syncNavState();
  setupRevealObserver();
  setupNavScroll();
  setupMethodLine();

  /* ---------- Marquee: duplicate track content for seamless loop ---------- */
  document.querySelectorAll('.marquee-track').forEach((track) => {
    if (track.dataset.cloned) return;
    duplicateMarquee(track);
  });

  /* ---------- Contact form: client-side validation, then opens the mail app ---------- */
  const contactForm = document.querySelector('#contact-form');
  if (contactForm) {
    const statusEl = contactForm.querySelector('.form-status');

    contactForm.addEventListener('submit', (e) => {
      let valid = true;
      contactForm.querySelectorAll('[required]').forEach((field) => {
        const errorEl = field.closest('.field')?.querySelector('.field-error');
        if (!field.value.trim()) {
          valid = false;
          if (errorEl) errorEl.style.display = 'block';
        } else if (errorEl) {
          errorEl.style.display = 'none';
        }
      });

      if (!valid) {
        e.preventDefault();
        return;
      }

      if (statusEl) {
        statusEl.hidden = false;
        statusEl.textContent = window.SAMI18N ? window.SAMI18N.t('contact.form.status') : '';
      }
    });
  }

  renderFeaturedProjects();

  /* ---------- Footer year ---------- */
  const yearEl = document.querySelector('#current-year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();
}

/* Cursor-following light on cards (CSS reads --mx / --my). One delegated
   listener, works for cards injected later (featured projects). */
function setupCardLight() {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (!window.matchMedia('(hover: hover)').matches) return;
  const selector = '.card, .story-card, .skill-group, .story-timeline > li, .cta-banner';
  document.addEventListener('pointermove', (event) => {
    const card = event.target instanceof Element ? event.target.closest(selector) : null;
    if (!card) return;
    const rect = card.getBoundingClientRect();
    card.style.setProperty('--mx', `${event.clientX - rect.left}px`);
    card.style.setProperty('--my', `${event.clientY - rect.top}px`);
  }, { passive: true });
}

document.addEventListener('DOMContentLoaded', setupCardLight);
document.addEventListener('DOMContentLoaded', initSite);
document.addEventListener('components:loaded', () => {
  initSite();
  // Header/footer arrive after DOMContentLoaded: refresh nav state and footer year.
  syncNavState();
  setupNavScroll();
  const yearEl = document.querySelector('#current-year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();
});
