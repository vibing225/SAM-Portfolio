-- =====================================================================
-- Seed 2026-12 — real projects (FR + EN), technologies.
--
-- Run AFTER database/migration_2026-12_projects_bilingual.sql.
-- Idempotent: rows are matched on `slug` (UNIQUE) — INSERT if missing,
-- UPDATE if a row with the same slug already exists.
-- `image_path` (screenshot) is left NULL on insert and NEVER overwritten
-- on update, so screenshots added from the admin are kept.
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- 1. Rename legacy rows so they are updated instead of duplicated.
--    (Only if the new slug does not already exist.)
-- ---------------------------------------------------------------------
UPDATE projects SET slug = 'casa'
WHERE slug = 'gestion-immo'
  AND (SELECT n FROM (SELECT COUNT(*) AS n FROM projects WHERE slug = 'casa') AS t) = 0;

UPDATE projects SET slug = 'amore-mio'
WHERE slug = 'amogemio-website'
  AND (SELECT n FROM (SELECT COUNT(*) AS n FROM projects WHERE slug = 'amore-mio') AS t) = 0;

UPDATE projects SET slug = 'menu-digital-demo'
WHERE slug = 'digital-menus'
  AND (SELECT n FROM (SELECT COUNT(*) AS n FROM projects WHERE slug = 'menu-digital-demo') AS t) = 0;

-- ---------------------------------------------------------------------
-- 2. Confirmed projects (order = display_order). Facts from Alpha and from
--    the public GitHub repositories (amoreV2, menu-le-patio, spawebsite…).
-- ---------------------------------------------------------------------
INSERT INTO projects (
    slug, category, status, project_status, featured, display_order,
    title, title_en,
    short_description, short_description_en,
    description, description_en,
    problem_fr, problem_en,
    solution_fr, solution_en,
    role_fr, role_en,
    technologies, project_url, github_url, image_path
) VALUES
(
    'super-app-sawa-mind-group', 'django-app', 'published', 'in-progress', 1, 1,
    'Super App — Sawa Mind Group', 'Super App — Sawa Mind Group',
    'Plateforme de marketplace multi-vendeurs avec équipe d''opérations intégrée, pour Conakry.',
    'Multi-vendor marketplace platform with a built-in operations team, for Conakry.',
    'En développement ; mise en ligne d''une version test prévue en janvier 2027. Code de l''entreprise (dépôt privé).',
    'In development; a test version is planned to go live in January 2027. Company code (private repository).',
    'L''entreprise gérait vendeurs, commandes, paiements et livraisons sans outil commun.',
    'The company was managing vendors, orders, payments and deliveries without a shared tool.',
    'Abonnements vendeurs (référence Orange Money validée par l''administrateur), catalogue, panier multi-boutiques et commande sans compte, suivi de commande ; « closers » qui confirment les commandes par téléphone et assignent un livreur ; écrans livreur (retrait, livraison, paiement en espèces ou Orange Money) ; stock réservé, libéré ou déduit selon l''état de la commande ; journal d''actions ; application installable (PWA). Cadrage et cahier des charges avec l''entreprise, décisions documentées.',
    'Vendor subscriptions (Orange Money reference validated by the administrator), catalogue, multi-shop cart and guest checkout, order tracking; "closers" who confirm orders by phone and assign a courier; courier screens (pickup, delivery, cash or Orange Money payment); stock reserved, released or deducted depending on the order status; action log; installable app (PWA). Scoping and requirements specification with the company, with documented decisions.',
    'Seul développeur — analyse des processus métier, conception et développement.',
    'Sole developer — business process analysis, design and development.',
    'Python, Django, PostgreSQL, Tailwind CSS, daisyUI, HTMX, Alpine.js, pytest',
    NULL, NULL, NULL
),
(
    'site-sawa-mind-group', 'business-site', 'published', 'completed', 0, 2,
    'Site de Sawa Mind Group', 'Sawa Mind Group website',
    'Site vitrine de l''entreprise : accueil, services, à propos, contact ; thème sombre, référencement (sitemap, robots), menu mobile.',
    'Company showcase website: home, services, about, contact; dark theme, SEO (sitemap, robots), mobile menu.',
    'Site en ligne : sawa-mindgroup.com.',
    'Live at sawa-mindgroup.com.',
    NULL, NULL,
    NULL, NULL,
    'Seul responsable du projet : conception, développement et mise en ligne.',
    'Sole developer: design, development and deployment.',
    'HTML, CSS, JavaScript',
    'https://sawa-mindgroup.com/', NULL, NULL
),
(
    'inter-departement-ukag', 'laravel-app', 'published', 'in-progress', 1, 3,
    'Inter-Département UKAG', 'UKAG Inter-Department Competition',
    'Plateforme de la compétition sportive inter-départements de l''Université Kofi Annan de Guinée (football hommes, football femmes, basketball ; 9 départements).',
    'Platform for the inter-department sports competition of Université Kofi Annan de Guinée (men''s football, women''s football, basketball; 9 departments).',
    'En cours de finalisation ; mise en service prévue pour l''édition 2027.',
    'Being finalised; planned to go into service for the 2027 edition.',
    'Le tirage, le calendrier, les classements et les résultats étaient gérés à la main.',
    'The draw, schedule, standings and results were managed by hand.',
    'Cycle de vie des éditions, tirage au sort automatisé, calendrier, classements avec départages, génération des demi-finales et de la finale, actualités, galerie, archives ; administration avec 3 rôles (super admin, gestion de la compétition, équipe média) ; sécurisation (limitation des tentatives, politique de mot de passe, en-têtes de sécurité) ; tests.',
    'Edition lifecycle, automated draw, schedule, standings with tie-breakers, generation of the semi-finals and final, news, gallery, archives; administration with 3 roles (super admin, competition management, media team); security (rate limiting, password policy, security headers); tests.',
    'Chef de projet et principal développeur, équipe de 3.',
    'Project lead and main developer, team of 3.',
    'PHP 8.3, Laravel 13, MySQL, Blade, Vite',
    NULL, 'https://github.com/vibing225/Inter-Faculte', NULL
),
(
    'casa', 'django-app', 'published', 'completed', 1, 4,
    'Casa', 'Casa',
    'Plateforme de réservation de logements en location.',
    'Booking platform for rental housing.',
    'Projet académique. Le site n''est plus en ligne ; le code source est disponible sur GitHub.',
    'Academic project. The site is no longer online; the source code is available on GitHub.',
    NULL, NULL,
    'Catalogue avec recherche et filtres, réservation avec contrôle des chevauchements de dates, simulation de paiement par carte (validation Luhn), tableau de bord d''administration, verrouillage après échecs de connexion, tests. Analyse Merise : cahier des charges, analyse conceptuelle, MCD.',
    'Catalogue with search and filters, booking with date-overlap checks, simulated card payment (Luhn validation), admin dashboard, account lockout after failed logins, tests. Merise analysis: requirements specification, conceptual analysis, conceptual data model (MCD).',
    'Chef d''équipe (6 étudiants), analyse Merise et développement de la majeure partie de l''application.',
    'Team lead (6 students), Merise analysis and development of most of the application.',
    'Python, Django, MySQL',
    NULL, 'https://github.com/vibing225/Gestion_Immo', NULL
),
(
    'amore-mio', 'business-site', 'published', 'near-completion', 0, 5,
    'Amore Mio', 'Amore Mio',
    'Site pour un glacier artisanal à Conakry, avec formulaires enregistrés en base et envoi d''e-mails.',
    'Website for an artisanal ice-cream shop in Conakry, with forms saved to a database and email sending.',
    'En cours de finalisation.',
    'Being finalised.',
    NULL, NULL,
    NULL, NULL,
    'Seul développeur : conception, développement et mise en ligne.',
    'Sole developer: design, development and deployment.',
    'PHP 8.1, SQLite, PHPMailer, HTML, CSS, JavaScript',
    'https://amore-mio.alwaysdata.net/', 'https://github.com/vibing225/amoreV2', NULL
),
(
    'menu-digital-demo', 'digital-menu', 'published', 'completed', 0, 6,
    'Menu digital (démo)', 'Digital menu (demo)',
    'Démonstration de menu de restaurant consultable sur téléphone via QR code : recherche, catégories, favoris.',
    'Demo of a restaurant menu viewed on a phone via QR code: search, categories, favourites.',
    'Démo : site statique, sans base de données.',
    'Demo: static website, no database.',
    NULL, NULL,
    NULL, NULL,
    'Seul développeur : conception et développement.',
    'Sole developer: design and development.',
    'HTML, CSS, JavaScript',
    'https://menu-le-patio.netlify.app/', 'https://github.com/vibing225/menu-le-patio', NULL
),
(
    'samispa', 'booking-system', 'published', 'completed', 0, 7,
    'SamiSpa', 'SamiSpa',
    'Site de réservation en ligne pour un spa.',
    'Online booking website for a spa.',
    'Réservations enregistrées dans un fichier JSON, sans base de données.',
    'Bookings stored in a JSON file, without a database.',
    NULL, NULL,
    'Réservation en ligne avec choix du service et des créneaux disponibles, prise en compte des jours de fermeture, envoi d''e-mails (PHPMailer), tableau de bord d''administration avec connexion et statistiques des réservations par service.',
    'Online booking with service and available time-slot selection, closing days taken into account, emails sent with PHPMailer, admin dashboard with login and booking statistics per service.',
    'Seul développeur : conception et développement.',
    'Sole developer: design and development.',
    'PHP, PHPMailer, HTML, CSS, JavaScript',
    NULL, 'https://github.com/vibing225/spawebsite', NULL
)
ON DUPLICATE KEY UPDATE
    category = VALUES(category),
    status = VALUES(status),
    project_status = VALUES(project_status),
    featured = VALUES(featured),
    display_order = VALUES(display_order),
    title = VALUES(title),
    title_en = VALUES(title_en),
    short_description = VALUES(short_description),
    short_description_en = VALUES(short_description_en),
    description = VALUES(description),
    description_en = VALUES(description_en),
    problem_fr = VALUES(problem_fr),
    problem_en = VALUES(problem_en),
    solution_fr = VALUES(solution_fr),
    solution_en = VALUES(solution_en),
    role_fr = COALESCE(VALUES(role_fr), role_fr),
    role_en = COALESCE(VALUES(role_en), role_en),
    technologies = VALUES(technologies),
    project_url = VALUES(project_url),
    github_url = VALUES(github_url);

-- ---------------------------------------------------------------------
-- 3. Unpublish anything that is not a confirmed project (reversible:
--    rows are set to draft, not deleted — delete them from the admin
--    if you want them gone for good).
-- ---------------------------------------------------------------------
UPDATE projects SET status = 'draft', featured = 0
WHERE slug NOT IN (
    'super-app-sawa-mind-group', 'site-sawa-mind-group', 'inter-departement-ukag',
    'casa', 'amore-mio', 'menu-digital-demo', 'samispa'
);
-- (Brasserie Artemis is intentionally NOT in this list: removed from the portfolio on 2026-12-11.)

-- ---------------------------------------------------------------------
-- 4. Spelling: "Kasa" → "Casa", "Platforme" → "Plateforme" everywhere.
-- ---------------------------------------------------------------------
UPDATE projects SET
    title = REPLACE(REPLACE(title, 'Kasa', 'Casa'), 'Platforme', 'Plateforme'),
    short_description = REPLACE(REPLACE(short_description, 'Kasa', 'Casa'), 'Platforme', 'Plateforme'),
    description = REPLACE(REPLACE(description, 'Kasa', 'Casa'), 'Platforme', 'Plateforme'),
    solution_fr = REPLACE(REPLACE(solution_fr, 'Kasa', 'Casa'), 'Platforme', 'Plateforme'),
    problem_fr = REPLACE(REPLACE(problem_fr, 'Kasa', 'Casa'), 'Platforme', 'Plateforme'),
    role_fr = REPLACE(REPLACE(role_fr, 'Kasa', 'Casa'), 'Platforme', 'Plateforme');

-- ---------------------------------------------------------------------
-- 5. Technologies (home marquee) — add the ones used in Super App.
-- ---------------------------------------------------------------------
INSERT INTO technologies (name, slug, logo_url, status, sort_order) VALUES
('PostgreSQL', 'postgresql', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/postgresql/postgresql-original.svg', 'active', 13),
('Tailwind CSS', 'tailwindcss', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg', 'active', 14),
('HTMX', 'htmx', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/htmx/htmx-original.svg', 'active', 15),
('pytest', 'pytest', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/pytest/pytest-original.svg', 'active', 16)
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    logo_url = VALUES(logo_url),
    status = VALUES(status),
    sort_order = VALUES(sort_order);
