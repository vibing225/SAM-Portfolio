-- =====================================================================
-- Migration 2026-12 — bilingual project fields, role, progress status,
-- display order and new categories.
--
-- Run ONCE on the existing database (AlwaysData → phpMyAdmin → SQL),
-- BEFORE database/seed_projects_2026-12.sql.
-- Safe to re-run: uses MariaDB "IF NOT EXISTS" (AlwaysData runs MariaDB).
--
-- Column conventions after this migration:
--   title / short_description / description   = French text (unchanged)
--   *_en                                       = English text
--   status          = publication state (draft / published) — unchanged
--   project_status  = real progress (completed / near-completion / in-progress)
--   featured        = shown in "Projets phares" on the home page (already existed)
-- =====================================================================

ALTER TABLE projects
    ADD COLUMN IF NOT EXISTS title_en VARCHAR(150) DEFAULT NULL AFTER title,
    ADD COLUMN IF NOT EXISTS short_description_en TEXT DEFAULT NULL AFTER short_description,
    ADD COLUMN IF NOT EXISTS description_en TEXT DEFAULT NULL AFTER description,
    ADD COLUMN IF NOT EXISTS problem_fr TEXT DEFAULT NULL AFTER description_en,
    ADD COLUMN IF NOT EXISTS problem_en TEXT DEFAULT NULL AFTER problem_fr,
    ADD COLUMN IF NOT EXISTS solution_fr TEXT DEFAULT NULL AFTER problem_en,
    ADD COLUMN IF NOT EXISTS solution_en TEXT DEFAULT NULL AFTER solution_fr,
    ADD COLUMN IF NOT EXISTS role_fr VARCHAR(255) DEFAULT NULL AFTER solution_en,
    ADD COLUMN IF NOT EXISTS role_en VARCHAR(255) DEFAULT NULL AFTER role_fr,
    ADD COLUMN IF NOT EXISTS project_status ENUM('completed', 'near-completion', 'in-progress') NOT NULL DEFAULT 'completed' AFTER status,
    ADD COLUMN IF NOT EXISTS display_order INT UNSIGNED NOT NULL DEFAULT 100 AFTER featured;

-- Categories: old ENUM('Web','Mobile','Gestion','Autres') → explicit project types.
ALTER TABLE projects MODIFY category VARCHAR(40) NOT NULL;

UPDATE projects SET category = CASE category
    WHEN 'Web' THEN 'business-site'
    WHEN 'Mobile' THEN 'digital-menu'
    WHEN 'Gestion' THEN 'django-app'
    WHEN 'Autres' THEN 'other'
    ELSE category
END;

UPDATE projects SET category = 'other'
WHERE category NOT IN ('business-site', 'booking-system', 'digital-menu', 'django-app', 'laravel-app', 'other');

ALTER TABLE projects
    MODIFY category ENUM('business-site', 'booking-system', 'digital-menu', 'django-app', 'laravel-app', 'other') NOT NULL DEFAULT 'other';
