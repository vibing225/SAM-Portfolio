# HANDOFF — Alpha Moussa Sow Portfolio Site

Read this first. It replaces having to re-explain the project in a new
environment. Written so an AI assistant or a human picking this up in
Cursor/Windsurf knows exactly what exists, why, and what's left.

---

## 1. Who this is for

- **Name:** Alpha Moussa Sow — this is the site identity everywhere (nav
  wordmark, titles, meta, hero, footer). Never "WebWizard".
- **Activity name:** not used as site branding anymore (see the branding
  decision below)
- **Status:** Completed a Licence 3 in MIAGE (Méthodes Informatiques
  Appliquées à la Gestion des Entreprises) at Université Kofi Annan de
  Guinée, Conakry, 2023–2026. **Since October 2026: Développeur at Sawa
  Mind Group, Conakry** (built and launched sawa-mindgroup.com; analysed the
  company's business processes and is the sole developer of the Super App
  platform). Still does client web work independently.
- **Languages:** French (langue de scolarité), English (courant). No
  certificates listed.
- **Audiences (2026-12):** recruiters/clients, **and French university
  admissions reviewers (Campus France, Licence MIAGE / informatique)** — the
  site must look finished, accurate and be in correct French in FR mode.
- **Positioning line:** "MIAGE Web & Information Systems Developer" /
  "Développeur Web & Systèmes d'Information, formation MIAGE"
- **Narrative arc:** Student → practical builder → independent developer →
  emerging professional. NOT "student with only academic assignments."
- **Two audiences at once:** recruiters/companies hiring interns or juniors,
  and potential freelance/business clients.

### ⚠️ Branding decision — read before touching copy
This is a **personal portfolio**, not a company site. Per the person's
explicit instruction:
- The site identity is **his own name, Alpha Moussa Sow** — nav wordmark,
  page `<title>` tags, meta descriptions, hero eyebrow, footer credit.
- The old activity-brand framing was removed entirely from the site copy.
- "Développeur freelance" / "freelance developer" is **not** the identity —
  it belongs in Experience as one professional experience among others
  (client/enterprise work alongside his studies), and in availability CTAs.
- About/Experience prose is written in **first person** ("Mon parcours",
  "J'ai réalisé…"), because it's his own site talking about himself.

### Confirmed real projects (the ONLY ones allowed in the Projects section)
| # | Project | Category | Status | Featured | Role |
|---|---|---|---|---|---|
| 1 | Super App — Sawa Mind Group | django-app | in-progress (test version planned Jan 2027) | yes | Sole developer — business process analysis, design, development |
| 2 | Site de Sawa Mind Group (sawa-mindgroup.com) | business-site | completed | no | Design, development, deployment, alone |
| 3 | Inter-Département UKAG | laravel-app | in-progress (service planned for the 2027 edition) | yes | Project lead and main developer, team of 3 |
| 4 | Casa (repo Gestion_Immo — formerly "Gestion_Immo"/"Kasa") | django-app | completed (academic, no longer online) | yes | Team lead (6 students), Merise analysis, most of the development |
| 5 | Amore Mio (formerly listed as "Amogemio Website") | business-site | near-completion | no | Sole developer (only contributor on GitHub amoreV2) |
| 6 | Menu digital (démo) — menu-le-patio | digital-menu | completed — **demo**, static site | no | Sole developer |
| 7 | SamiSpa (repo: spawebsite — confirmed by Alpha) | booking-system | completed | no | Sole developer |

Source of truth for the texts: `database/seeds/projects_2026-12.sql`.
Alpha (2026-12-11): on every project he either worked alone or was the
team leader. SamiSpa = GitHub repo `spawebsite` (PHP, PHPMailer, HTML, CSS,
JS; bookings in a JSON file; admin dashboard). **Brasserie Artemis / Artemus
is NOT to be shown in the portfolio** (decision 2026-12-11) — the seed sets
it to draft.

**Never** show as portfolio work: old CV filler like "Plateforme
Immobilière & Réservation," "Application de Gestion de Plannings,"
"Plateforme E-Learning Intégrée" — these are outdated, not confirmed real work.

**Never show as completed:** University Games / Jeux Universitaires and
Yame (dating app) — concept stage only, university-games/dating apps for
Guinea. Only allowed in a clearly separate "Upcoming / Currently Building"
section, never mixed with finished work, and only if explicitly requested.

### Contact info (real, verified — use only this)
- Location: Conakry, Guinée
- Email: 22mysam@gmail.com (confirmed by Alpha, 2026-12-11 — the old
  22nysam@ in this file was a typo)
- Phone: +224 612522199

### Technical profile
All of these are "used in project" — none is "learning" anymore:
- **Interface:** HTML, CSS, JavaScript, Bootstrap, Tailwind CSS (Super App),
  HTMX (Super App)
- **Back-end:** PHP, Python, Django (Super App, Casa), Laravel
  (Inter-Département UKAG — no longer "learning")
- **Data / methods:** MySQL, PostgreSQL (Super App), Merise MCD/MLD (Casa)
- **Testing:** pytest (Super App)
- **Tools/deployment:** Git/GitHub, VS Code, Netlify, AlwaysData, FileZilla,
  WinSCP, AI-assisted dev tools (fine to acknowledge as part of the
  workflow, not a replacement for understanding the code)

### Hard content rules (non-negotiable)
- Never invent: projects, clients, employers, awards, certifications,
  GitHub repos, results/metrics, user counts, revenue, technologies not
  actually used, testimonials, or "expert" claims without evidence.
- Never present an unfinished project as complete.
- If real project info (screenshots, links, descriptions) isn't available
  yet: use clearly generic placeholder copy ("Description à venir" /
  "Description coming soon") — never fabricate specifics even as a
  placeholder.
- If information is missing, ask for it or leave it out. Real project
  details should come from inspecting the actual site/repo, not memory.

---

## 2. Tech stack (locked)

| Layer | Technology |
|---|---|
| Frontend structure | HTML5 |
| Styling | CSS3 (custom, no heavy framework) |
| Interactivity/animation | Vanilla JavaScript |
| Projects section (dynamic) | PHP |
| Database | MySQL |
| Admin panel | PHP + MySQL, session-based auth |
| Hosting | AlwaysData |
| Deployment | FileZilla / WinSCP |
| Version control | Git / GitHub |

**Static pages** (plain HTML/CSS/JS, no database): Home, About, Skills,
Experience, Contact.
**Dynamic** (PHP + MySQL): Projects section + everything the admin panel edits.

**Language:** Bilingual FR/EN. Toggle in the nav, persists via
`localStorage`. All static content needs both languages.

---

## 3. Design system (locked — reuse exactly, don't reinvent per page)

Implemented as CSS custom properties in `public/assets/css/tokens.css`. Two themes now
live side by side:

**Dark (default):**
```
--bg: #0A0F1C        --surface: #121A2C     --surface-2: #182238
--line: #24304A       --text: #E9EDF6        --text-dim: #8D97AE
--accent: #E8A33D     --accent-dim: #B9822E
```

**Light** (`[data-theme="light"]` on `<html>`, toggled + persisted like the
language switch):
```
--bg: #F5F3EE        --surface: #FFFFFF     --surface-2: #ECE8DF
--line: #DCD5C6       --text: #171A21        --text-dim: #5C6270
--accent: #C97B1F     --accent-dim: #A5651A
```
Light-theme hex values are a first pass — contrast has not had a full WCAG
AA pass yet in light mode specifically (dark mode was designed against the
spec's palette; light mode was derived to match). Worth auditing before ship.

**Typography:** Space Grotesk (display), Inter (body), JetBrains Mono
(labels/eyebrows/mono accents) — loaded via Google Fonts CDN in every
page's `<head>`.

**Signature visual motif:** animated SVG "node/schema" graphic (dots
connected by lines) in the hero — draws in on load, nodes float gently, and
now tilts subtly on cursor move (see §5). Ties to the MIAGE/information-
systems identity.

**Motion requirements:** scroll-triggered reveals via `IntersectionObserver`
(fade + slide, staggered), infinite auto-scrolling tech marquee (devicon
CDN icons, pauses on hover), hover lift/glow on cards, all of it disabled
under `prefers-reduced-motion`.

---

## 4. Site structure as it exists right now

Restructured 2026-12-14: only `public/` is served (see docs/DEPLOYMENT.md).

```text
SAM-Portfolio/
├── public/                     ← WEB ROOT: the only folder Apache serves
│   ├── index.php / index.html  Home (index.php sends to setup.php until configured)
│   ├── about.html (+ parcours, skills)  contact.html  experience.html + skills.html (redirects)
│   ├── contact-submit.php      Contact form handler
│   ├── setup.php               First-launch wizard (writes ../.env)
│   ├── projects/index.php      Public projects page (MySQL)
│   ├── admin/                  Admin panel (login, projects, technologies)
│   ├── api/                    JSON endpoints: projects.php, technologies.php
│   ├── partials/               header.html, footer.html (injected by includes.js)
│   ├── assets/
│   │   ├── css/                tokens, base, components, pages, admin
│   │   ├── js/                 i18n, includes, main, techs, admin
│   │   └── img/                portrait.png
│   ├── uploads/                Images uploaded from the admin (PHP disabled inside)
│   └── .htaccess               Security headers, no directory listing
├── src/                        PHP code, not web-reachable
│   ├── Validator.php           Input validation + safe uploads
│   ├── DatabaseInstaller.php   Creates / upgrades the database
│   └── admin_layout.php        Admin sidebar / top bar / icons
├── config/                     app.php (env, session, helpers), db.php (PDO)
├── database/
│   ├── schema.sql              Tables
│   ├── migrations/             2026-12_projects_bilingual.sql
│   ├── seeds/                  projects_2026-12.sql
│   └── setup.php               CLI installer: php database/setup.php
├── docs/                       DEPLOYMENT.md, HANDOFF.md
├── .env / .env.example         Secrets (never committed) / template
├── .htaccess                   Fallback: forwards every request into public/
├── composer.json
└── README.md
```

---

## 5. What's been built (progress log)

**Session 1 — static skeleton:**
- Full design token system implemented as CSS variables
- All 6 static pages built with real bilingual copy (not lorem ipsum),
  matching the content rules in §1
- Bilingual FR/EN via `data-i18n` / `data-i18n-attr`, toggle in nav,
  persisted to `localStorage`
- Animated SVG node/schema hero graphic (stroke-draw-in + floating nodes)
- Scroll-triggered reveals (`IntersectionObserver`, staggered via
  `data-reveal-delay`)
- Infinite tech logo marquee (devicon CDN), pauses on hover
- Projects page built as an honest empty state — filter tabs are visual
  only, one placeholder card, HTML comment marking the PHP insertion point
- Admin page is a placeholder shell with the spec written into an HTML
  comment — no auth/logic
- Accessibility pass: semantic HTML, skip link, visible focus states, alt
  text, labeled form fields with error slots, responsive nav (hamburger
  under 860px), `prefers-reduced-motion` respected everywhere

**Session 2 — this round:**
- Added more motion/"life" to the pages:
  - Hero copy now does a staggered fade-up load-in (eyebrow → h1 → lead →
    buttons), independent of scroll position
  - Hero SVG graphic tilts subtly on cursor movement (`perspective` +
    `rotateX/rotateY`, resets on mouse leave)
  - Cards (project placeholders, about cards, contact cards) now have a
    cursor-following radial glow on hover, layered on top of the existing
    lift + border-glow
  - All of the above fully gated behind `prefers-reduced-motion`

**Session 3 — identity refactor:**
- Replaced the activity-brand identity with **Alpha Moussa Sow** across all
  pages: `<title>`, meta descriptions, nav/footer wordmark, hero eyebrow,
  footer credit line
- Rewrote About and Experience copy in first person (FR + EN)
- Moved the freelance framing into Experience ("Fin de Licence &
  expériences en freelance") and availability CTAs, not the site identity
- Renamed the language `localStorage` key to `portfolio-lang`
- Fixed a missing comma in the EN i18n dictionary that silently broke every
  EN translation after `footer.built`

---

**Session 4 — 2026-12 update (Campus France readiness):**
- Projects: DB migration `database/migrations/2026-12_projects_bilingual.sql`
  (adds `title_en`, `short_description_en`, `description_en`,
  `problem_fr/en`, `solution_fr/en`, `role_fr/en`, `project_status`,
  `display_order`; categories become business-site / booking-system /
  digital-menu / django-app / laravel-app / other). `featured` already
  existed. Seed `database/seeds/projects_2026-12.sql` (8 real projects,
  idempotent, matched on slug; unconfirmed rows set to draft).
- Column conventions: `title` / `short_description` / `description` = FR;
  `description` is used as a short "note" (status/context) on the card;
  `status` = publication (draft/published), `project_status` = real progress.
- Projects page: status badge + role on every card that has one, problem /
  solution in a collapsible block, filters only for categories that have
  projects, FR/EN via `.i18n-fr` / `.i18n-en` spans.
- Admin form/dashboard: all new fields; the slug is now kept on edit (it is
  the key used by the seed files).
- Home: placeholder note removed; featured projects loaded from the API and
  the section is hidden if none; duplicate skills list removed (now only on
  skills.html); "Approche" card → « Licence MIAGE · Développeur chez Sawa
  Mind Group ».
- skills.html and experience.html are real pages again (they were
  redirects) and are in the nav (6 entries, also in the mobile bar).
- i18n: every visible string on public pages has FR + EN; header/footer are
  now translated (they were injected after translation ran); `<title>`
  follows the language; FR proofread (elision, agreement, « e-mail »).
- Accessibility: marquee icons decorative (alt="" aria-hidden), duplicated
  marquee items aria-hidden, skip link translated and `#main` on every page,
  active nav item fixed (was never highlighted).

## 6. What's next (in spec order)

The original 11-step build sequence from the build spec, with status:

1. ✅ Static HTML/CSS structure, all pages, mobile-first
2. ✅ Visual identity/base styles
3. ✅ Animation system (scroll-reveal, marquee, transitions) — plus the
   extra motion added in session 2
4. ✅ Bilingual FR/EN toggle system
5. ✅ MySQL schema + PHP backend for Projects (see §7 for the real schema)
6. ✅ Public Projects page pulling from DB, with working category filters
7. ✅ Admin panel: auth, dashboard, CRUD (projects + technologies)
8. ⬜ **Contact form wiring** — currently client-side validation only
   (`public/assets/js/main.js`), no server-side handler
9. ⬜ **Accessibility pass** — a first pass is already in (see §5), but
   worth a dedicated audit once dynamic content exists, and a WCAG AA
   contrast check on the new light theme specifically
10. ⬜ **Performance pass** — image optimization, lazy loading, minification
11. ⬜ **Deploy to AlwaysData**

### Also worth doing, not in the original spec
- Real content for the 5 confirmed projects (screenshots, descriptions,
  live/GitHub links) — must come from inspecting the actual
  sites/repos, never invented
- A headshot/photo for the About page (`avatar-frame` placeholder is
  waiting for it)
- Page `<title>` tags don't currently update on language toggle — only
  `data-i18n` elements do. Minor, but worth fixing if it bugs you
- Light-theme contrast audit (see §3 note)

---

## 7. Admin panel spec (for step 7)

**Scope: Projects only.** Nothing else on the site is admin-editable.

### `projects` table (as implemented — see database/schema.sql)
```
id, slug (UNIQUE, stable key)
title (FR), title_en
category ENUM(business-site, booking-system, digital-menu, django-app, laravel-app, other)
short_description (FR), short_description_en
description (FR, short note: status/context), description_en
problem_fr, problem_en, solution_fr, solution_en
role_fr, role_en
technologies (comma-separated)
image_path (screenshot), project_url, github_url
status ENUM(draft, published)                          -- publication
project_status ENUM(completed, near-completion, in-progress) -- must reflect true status
featured (home page), display_order
created_at, updated_at
```

### `admin_users` table
```
id (PK)
username
password_hash
last_login
```

### Features
- Secure login: `password_hash()` / `password_verify()`, PHP sessions,
  CSRF tokens, rate-limiting/lockout on failed logins
- Dashboard listing all projects with edit/delete
- Add/edit form: bilingual fields, image upload with validation, status
  dropdown
- Delete with confirmation
- Logout
- All `/admin` routes require a valid session
- **All DB queries via prepared statements — no raw SQL concatenation,
  ever**

Reuse `tokens.css` / `components.css` / `pages.css` for the admin UI —
don't design it from scratch.

---

## 8. Accessibility requirements (ongoing)

Semantic HTML, proper heading hierarchy, alt text on all images, WCAG AA
contrast, visible keyboard focus states, logical tab order,
`prefers-reduced-motion` fallback, associated form labels/errors,
responsive mobile/tablet/desktop. Already implemented for the static
skeleton; re-verify once dynamic content and the admin panel land.

**Session 5 — 2026-12-14:**
- Admin panel redesigned: sidebar layout (`src/admin_layout.php`), stats,
  searchable/filterable tables with thumbnails, sectioned forms with FR/EN
  switch, image preview, new login page (`public/assets/css/admin.css`,
  `public/assets/js/admin.js`).
- Status labels are plain coloured text with a dot (no pills), front + admin.
- Project cards shortened: 3-line summary, 4 techs + "+N", role / problem /
  solution / note inside « En savoir plus ». URLs in notes are clickable.
- Image paths fixed (relative, so uploads also show from a sub-folder).
- Folder restructure: `public/` web root, `src/`, `database/migrations|seeds`,
  `docs/`; root `.htaccess` fallback forwards into `public/`. Fixed the old
  `.htaccess` rule that never actually blocked `config/` and `database/`.
- About + Skills merged into about.html (#competences); skills.html redirects there; nav has 5 entries.
- New footer: contact call-to-action band (hidden on the contact page), bio, Navigation / Contact / Code columns, back-to-top.

### 2026-12-15
- Parcours merged into À propos as `#parcours` (single timeline: job, freelance,
  education). `experience.html` is now a redirect; nav has 4 entries.
- À propos: profile card (initials, role, education, languages, base) replaces the
  stock silhouette and the Formation/Langues band; hero lead line added.
- Project cards without an image show a framed cover (title + first 3 techs).
- Section spacing reduced site-wide (padding-block: --space-7).
