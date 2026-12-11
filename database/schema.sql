CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

CREATE TABLE IF NOT EXISTS projects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,                -- French title
    title_en VARCHAR(150) DEFAULT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    category ENUM('business-site', 'booking-system', 'digital-menu', 'django-app', 'laravel-app', 'other') NOT NULL DEFAULT 'other',
    short_description TEXT NOT NULL,            -- French
    short_description_en TEXT DEFAULT NULL,
    description TEXT NOT NULL,                  -- French
    description_en TEXT DEFAULT NULL,
    problem_fr TEXT DEFAULT NULL,
    problem_en TEXT DEFAULT NULL,
    solution_fr TEXT DEFAULT NULL,
    solution_en TEXT DEFAULT NULL,
    role_fr VARCHAR(255) DEFAULT NULL,
    role_en VARCHAR(255) DEFAULT NULL,
    technologies TEXT DEFAULT NULL,
    project_url VARCHAR(255) DEFAULT NULL,
    github_url VARCHAR(255) DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',              -- publication
    project_status ENUM('completed', 'near-completion', 'in-progress') NOT NULL DEFAULT 'completed', -- real progress
    featured TINYINT(1) NOT NULL DEFAULT 0,
    display_order INT UNSIGNED NOT NULL DEFAULT 100,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS technologies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    logo_path VARCHAR(255) DEFAULT NULL,
    logo_url VARCHAR(255) DEFAULT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO technologies (name, slug, logo_url, status, sort_order)
VALUES
('HTML5', 'html5', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg', 'active', 1),
('CSS3', 'css3', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg', 'active', 2),
('JavaScript', 'javascript', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg', 'active', 3),
('Bootstrap', 'bootstrap', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/bootstrap/bootstrap-original.svg', 'active', 4),
('PHP', 'php', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg', 'active', 5),
('MySQL', 'mysql', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg', 'active', 6),
('Python', 'python', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg', 'active', 7),
('Django', 'django', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/django/django-plain.svg', 'active', 8),
('Laravel', 'laravel', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg', 'active', 9),
('Git', 'git', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg', 'active', 10),
('GitHub', 'github', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/github/github-original.svg', 'active', 11),
('VS Code', 'vscode', 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vscode/vscode-original.svg', 'active', 12)
ON DUPLICATE KEY UPDATE
    logo_url = VALUES(logo_url),
    status = VALUES(status),
    sort_order = VALUES(sort_order);

-- Projects are seeded from database/seed_projects_2026-12.sql (real projects only).
