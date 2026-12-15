# Alpha Moussa Sow — Portfolio

Responsive French/English portfolio built with PHP, MySQL, HTML, CSS, and JavaScript. The site includes a dynamic projects page, an admin area for project and technology management, and a contact page with email and WhatsApp options.

## Requirements

- PHP 8.1+ with PDO MySQL, fileinfo, mbstring, and sessions
- MySQL 5.7+ or MariaDB 10.3+
- Apache/XAMPP or compatible PHP hosting

## Local setup

1. Put the project folder in your PHP server (e.g. `C:\xampp\htdocs\SAM-Portfolio`) and install dependencies with Composer (`composer install`).
2. Open the site through the local web server. The root `.htaccess` forwards everything into `public/`, and the setup wizard creates the private `.env` configuration, the admin account and the database (or run `php database/setup.php`).
3. Sign in at `/admin/login.php` to manage projects and technologies.

Never commit `.env`, uploaded media, local setup markers, or private project notes. `.env.example` contains placeholders only. Keep the upload-directory `.htaccess` files in place to prevent uploaded scripts from executing.

## Folder structure

Only `public/` is served to visitors. Configuration, secrets, PHP classes and SQL files sit beside it, out of reach of the browser. In production, point the site's document root at `public/`.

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

## Main routes

- `/` — portfolio home page
- `/about.html` (with the timeline at `#parcours` and skills at `#competences`), `/contact.html` — portfolio sections (`/experience.html` and `/skills.html` redirect to those sections)
- `/projects/index.php` — published projects and category filters
- `/admin/login.php` — admin sign-in
- `/api/projects.php` and `/api/technologies.php` — public JSON endpoints

The site uses a fixed dark theme, reduced-motion preferences, and a French/English language toggle.