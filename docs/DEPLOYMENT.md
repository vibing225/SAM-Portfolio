# 🚀 Production Deployment Guide

This guide provides step-by-step instructions to deploy the portfolio to any standard PHP/MySQL hosting provider (e.g., **AlwaysData**, **cPanel**, **Hostinger**, **OVH**, or **VPS / Apache**).

---

## 📋 Requirements

- **PHP**: `8.1` or higher (with extensions: `pdo_mysql`, `fileinfo`, `mbstring`, `session`)
- **Web Server**: Apache (with `mod_rewrite` & `mod_headers` enabled) or Nginx
- **Database**: MySQL 5.7+ / MariaDB 10.3+

---

## 📁 1. Project Structure & Files to Upload

Upload the **whole project folder** (not only `public/`) to your hosting account, e.g. `~/www/portfolio/` on AlwaysData.

Then set the site's **document root to `public/`**:
- **AlwaysData**: Web → Sites → edit the site → *Root directory* → `/www/portfolio/public` (adjust to your folder) → Save.
- **cPanel / other hosts**: Domains → document root → `…/portfolio/public`.

If your host does not let you change it, it still works: the root `.htaccess` forwards every request into `public/` (needs `mod_rewrite`), so `config/`, `src/`, `database/` and `.env` stay unreachable.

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

## 🗄️ 2. Create MySQL Database & Import Schema

### Option A: Via phpMyAdmin (Recommended for AlwaysData / cPanel)
1. Log into your hosting dashboard and open **phpMyAdmin**.
2. Create a new database (e.g. `youruser_portfolio` or `portfolio_db`) with collation `utf8mb4_unicode_ci`.
3. Click on the **Import** tab.
4. Select the file `database/schema.sql` from your local project and click **Import**.
5. Note your database credentials:
   - **Database Host** (e.g. `mysql-yourname.alwaysdata.net` or `localhost` / `127.0.0.1`)
   - **Database Name**
   - **Database User**
   - **Database Password**

### Option B: Via SSH / Terminal
```bash
mysql -h <DB_HOST> -u <DB_USER> -p <DB_NAME> < database/schema.sql
```

---

## ⚙️ 3. Environment Configuration (`.env`)

You can configure the project in one of two ways:

### Method 1: Automatic Setup Wizard (Easiest)
1. Open your domain in your browser: `https://your-portfolio-domain.com/`
2. You will be automatically redirected to `/setup.php`.
3. Enter your desired **Admin Username** and a secure **Password** (min. 8 characters).
4. Submit the form. The wizard will automatically create `.env` and `.setup-complete`.
5. Open `.env` (via File Manager or FTP) to ensure your database connection credentials match your hosting database:

```env
DB_HOST=mysql-yourname.alwaysdata.net
DB_NAME=youruser_portfolio
DB_USER=youruser_db
DB_PASS=your_strong_password
APP_TIMEZONE=Africa/Conakry
ADMIN_USERNAME=admin
ADMIN_PASSWORD_HASH=$2y$10$...
```

### Method 2: Manual `.env` File Creation
Create a file named `.env` at the root of your project:
```env
DB_HOST=127.0.0.1
DB_NAME=portfolio_db
DB_USER=your_db_user
DB_PASS=your_db_password
APP_TIMEZONE=Africa/Conakry
ADMIN_USERNAME=admin
ADMIN_PASSWORD_HASH=$2y$10$YOUR_GENERATED_BCRYPT_HASH
```

> **Tip**: To generate a bcrypt hash locally:
> ```bash
> php -r "echo password_hash('YourSecurePassword', PASSWORD_BCRYPT), PHP_EOL;"
> ```
> Also create an empty marker file named `.setup-complete` at the project root to mark the setup as finished.

---

## 🔒 4. File Permissions & Security

Ensure write permissions for the PHP process on upload folders and configuration files:

```bash
# Upload folders (read, write, execute)
chmod -R 755 public/uploads/

# Configuration files (read & write for owner only)
chmod 600 .env
chmod 644 .htaccess
```

### Security Built-in:
- Only `public/` is web-reachable: `.env`, `config/`, `src/` and `database/` live outside it. The root `.htaccess` keeps that true even if the document root is the project folder.
- `public/uploads/.htaccess` disables PHP script execution inside the upload directories to prevent webshell uploads.
- Form submissions are guarded with CSRF protection and schema-based input sanitization.

---

## 🔑 5. Accessing the Admin Panel

1. Go to: `https://your-portfolio-domain.com/admin/login.php`
2. Log in using your configured **Username** and **Password**.
3. From the dashboard:
   - Add, edit, or delete **Projects**.
   - Manage your **Technologies** list.
   - Upload screenshots and project logos.

---

## ✅ 6. Post-Deployment Verification Checklist

- [ ] **Homepage (`/`)**: Displays hero section, dynamic projects, and technology carousel.
- [ ] **Projects Page (`/projects/index.php`)**: Category filters work (Web, Mobile, Gestion, Autres) and load cards from MySQL.
- [ ] **API Endpoints**:
  - `GET /api/projects.php?limit=6` returns valid JSON with status 200.
  - `GET /api/technologies.php` returns active technologies JSON.
- [ ] **Admin Login (`/admin/login.php`)**: Authenticates successfully and redirects to `/admin/dashboard.php`.
- [ ] **Image Uploads**: Creating a project with an image correctly saves the file in `public/uploads/projects/` and displays it.
- [ ] **Theme & Language**: Fixed dark theme and French/English toggle work smoothly.

---

## ❓ 7. Troubleshooting & FAQ

| Issue | Cause | Solution |
| :--- | :--- | :--- |
| **Redirects in loop to `/setup.php`** | Missing `.env` or `.setup-complete` | Visit `/setup.php` and submit the first-launch setup form, or create `.setup-complete` manually. |
| **500 Internal Server Error** | Missing PHP extension or DB credentials error | Check server error logs. Verify `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in `.env`. |
| **Uploaded images return 403 or fail to upload** | Directory permissions or missing folder | Ensure `public/uploads/projects` and `public/uploads/tech` exist and have `755` permissions. |
| **Database error on `/projects/index.php`** | Database schema not imported | Import `database/schema.sql` in phpMyAdmin. |
| **CSS/JS not loading** | Incorrect base URL or rewrite issues | Ensure `.htaccess` is uploaded and Apache `mod_headers` & `mod_rewrite` are active. |

## Update 2026-12 — projects (run once on AlwaysData)

1. Back up the database first (phpMyAdmin → Export).
2. Upload the changed files (FileZilla / WinSCP).
3. phpMyAdmin → select the portfolio database → SQL tab → run, in this order:
   1. `database/migrations/2026-12_projects_bilingual.sql`
   2. `database/seeds/projects_2026-12.sql`
   Both files can be re-run safely (MariaDB `IF NOT EXISTS`, upsert on `slug`).
4. Check `/projects/index.php` and the home page "Projets phares".

## Update 2026-12-14 — new folder structure (do once)

1. Back up the site folder and the database.
2. Upload the new tree (the whole project). Keep your existing `.env` and `.setup-complete` **at the project root** (next to `public/`, not inside it).
3. Move any images already uploaded from `uploads/` to `public/uploads/` (same sub-folders). Paths saved in the database (`uploads/projects/…`) do not change.
4. Delete the old top-level folders/files that moved: `admin/`, `api/`, `css/`, `js/`, `includes/`, `projects/`, `uploads/`, `*.html`, `index.php`, `setup.php`, `contact-submit.php`, `businessman-512x512.png`.
5. AlwaysData → set the site's root directory to `…/public` (recommended; the root `.htaccess` covers you until then).
6. Check: home, `/projects/`, `/admin/login.php`, and that `/config/db.php` and `/.env` return 403/404.

## InfinityFree (free hosting, used since 2026-12-16)

AlwaysData refused the sign-up, so the site runs on InfinityFree (PHP + MySQL, FTP only).

1. Create a hosting account and a MySQL database in the InfinityFree control panel.
2. Upload the project with FileZilla (host `ftpupload.net`, port 21, the hosting
   account's FTP password from *FTP Details*). Put the **contents** of the repo in
   `htdocs/` (not `.git`, not a local `.env`). The site's document root cannot be
   changed there: the root `.htaccess` rewrites every request into `public/`, so
   `config/`, `src/`, `database/` and `.env` stay unreachable.
3. Edit `htdocs/.env` (enable *Force showing hidden files* in FileZilla):
   ```
   DB_HOST=sqlXXX.infinityfree.com
   DB_NAME=if0_XXXXXXXX_<name>
   DB_USER=if0_XXXXXXXX
   DB_PASS=<MySQL password>
   APP_TIMEZONE=Africa/Conakry
   ADMIN_USERNAME=admin
   ADMIN_PASSWORD_HASH=<bcrypt hash>
   ```
   The setup page only asks for the admin account; it fills DB values with local
   defaults (127.0.0.1 / root), so set the DB lines by hand, then reload `/setup.php`.
4. Admin login: the username is always `admin` (constant in `config/app.php`).
   To reset the password, generate a hash without shell-quoting problems:
   `C:\xampp\php\php.exe -r "echo password_hash(trim(fgets(STDIN)), PASSWORD_BCRYPT), PHP_EOL;"`
   (type the password, press Enter) and paste it as `ADMIN_PASSWORD_HASH=`.
5. Project images are not in the seed: re-upload them from `/admin/`.
6. Updates: re-upload the changed files over FTP (no git on this host).
   A new subdomain can take up to a few hours before it resolves.
