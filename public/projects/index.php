<?php

require_once __DIR__ . '/../../config/db.php';

enforceSecurityHeaders();

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Outputs FR + EN versions; CSS shows the one matching <html lang>. */
function bi(?string $fr, ?string $en = null): string
{
    $fr = trim((string) $fr);
    $en = trim((string) $en);
    if ($en === '' || $en === $fr) {
        return e($fr);
    }
    return '<span class="i18n-fr" lang="fr">' . e($fr) . '</span><span class="i18n-en" lang="en">' . e($en) . '</span>';
}

/** Turns http(s) URLs inside already-escaped HTML into links. */
function linkify(string $html): string
{
    return (string) preg_replace_callback('#https?://[^\s<"\']+#i', static function (array $m): string {
        $url = rtrim($m[0], '.,;:)');
        $rest = substr($m[0], strlen($url));
        return '<a href="' . $url . '" target="_blank" rel="noopener noreferrer">' . $url . '</a>' . $rest;
    }, $html);
}

function isHttpUrl(?string $url): bool
{
    return preg_match('#^https?://#i', (string) $url) === 1;
}

$queryValidator = Validator::make($_GET);
$queryValidator->validate([
    'category' => 'nullable|in:' . implode(',', array_merge(['all'], ALLOWED_CATEGORIES)),
]);
$categoryFilter = (string) ($queryValidator->get('category') ?? 'all');

$projects = [];
$availableCategories = [];
$dbError = false;

try {
    $pdo = getDbConnection();

    // Only show filters for categories that actually have published projects.
    $catStmt = $pdo->prepare('SELECT DISTINCT category FROM projects WHERE status = :status');
    $catStmt->execute(['status' => 'published']);
    $usedCategories = array_column($catStmt->fetchAll(), 'category');
    $availableCategories = array_values(array_filter(ALLOWED_CATEGORIES, static fn($c) => in_array($c, $usedCategories, true)));

    if ($categoryFilter !== 'all' && !in_array($categoryFilter, $availableCategories, true)) {
        $categoryFilter = 'all';
    }

    $sql = 'SELECT * FROM projects WHERE status = :status';
    $params = ['status' => 'published'];
    if ($categoryFilter !== 'all') {
        $sql .= ' AND category = :category';
        $params['category'] = $categoryFilter;
    }
    $sql .= ' ORDER BY display_order ASC, created_at DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $projects = $stmt->fetchAll();
} catch (Throwable $e) {
    $dbError = true;
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title data-i18n="meta.projects.title">Projets — Alpha Moussa Sow</title>
    <meta name="description" content="Projets d'Alpha Moussa Sow : applications web, plateformes métier et sites réalisés en entreprise, pour des clients et à l'université." />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/tokens.css" />
    <link rel="stylesheet" href="../assets/css/base.css" />
    <link rel="stylesheet" href="../assets/css/components.css" />
    <link rel="stylesheet" href="../assets/css/pages.css" />
</head>
<body data-page="projects">
    <a class="skip-link" href="#main" data-i18n="a11y.skip">Aller au contenu</a>

    <div data-include="header"></div>

    <main id="main">
        <section class="page-hero">
            <div class="container">
                <div class="section-head reveal reveal-up">
                    <span class="eyebrow" data-i18n="projects.eyebrow">Projets</span>
                    <h1 data-i18n="projects.title">Projets réalisés et en cours</h1>
                    <p class="text-dim" data-i18n="projects.lead">Applications web, plateformes métier et sites réalisés en entreprise, pour des clients et à l'université. Chaque fiche indique l'état réel du projet et mon rôle.</p>
                </div>
            </div>
        </section>

        <section class="projects-shell">
            <div class="container">
                <?php if ($dbError): ?>
                    <div class="alert alert-error project-alert" role="alert">
                        <?= bi('Impossible de charger les projets pour le moment. Merci de réessayer plus tard.', 'Projects cannot be loaded right now. Please try again later.'); ?>
                    </div>
                <?php endif; ?>

                <?php if (count($availableCategories) > 1): ?>
                    <nav class="filter-bar reveal reveal-up" aria-label="Filtrer les projets" data-i18n-attr="aria-label:projects.filter.label">
                        <a class="filter-chip<?= $categoryFilter === 'all' ? ' active' : ''; ?>" href="?category=all"<?= $categoryFilter === 'all' ? ' aria-current="page"' : ''; ?>><?= bi('Tous', 'All'); ?></a>
                        <?php foreach ($availableCategories as $category): ?>
                            <a class="filter-chip<?= $categoryFilter === $category ? ' active' : ''; ?>" href="?category=<?= e($category); ?>"<?= $categoryFilter === $category ? ' aria-current="page"' : ''; ?>>
                                <?= bi(projectLabel(CATEGORY_LABELS, $category, 'fr'), projectLabel(CATEGORY_LABELS, $category, 'en')); ?>
                            </a>
                        <?php endforeach; ?>
                    </nav>
                <?php endif; ?>

                <?php if ($projects): ?>
                    <div class="project-grid">
                        <?php foreach ($projects as $project): ?>
                            <?php
                            $titleFr = (string) $project['title'];
                            $titleEn = (string) ($project['title_en'] ?? '') ?: $titleFr;
                            $roleFr = trim((string) ($project['role_fr'] ?? ''));
                            $roleEn = trim((string) ($project['role_en'] ?? '')) ?: $roleFr;
                            $problemFr = trim((string) ($project['problem_fr'] ?? ''));
                            $problemEn = trim((string) ($project['problem_en'] ?? '')) ?: $problemFr;
                            $solutionFr = trim((string) ($project['solution_fr'] ?? ''));
                            $solutionEn = trim((string) ($project['solution_en'] ?? '')) ?: $solutionFr;
                            $noteFr = trim((string) ($project['description'] ?? ''));
                            $noteEn = trim((string) ($project['description_en'] ?? '')) ?: $noteFr;
                            $projectStatus = (string) ($project['project_status'] ?? 'completed');
                            ?>
                            <article class="story-card project-card reveal reveal-up">
                                <div class="project-image">
                                    <?php if (!empty($project['image_path'])): ?>
                                        <?php $img = isHttpUrl($project['image_path']) ? (string) $project['image_path'] : '../' . ltrim((string) $project['image_path'], '/'); ?>
                                        <img src="<?= e($img); ?>" alt="<?= e('Capture d\'écran — ' . $titleFr); ?>" loading="lazy" />
                                    <?php else: ?>
                                        <?php $phStack = array_slice(array_values(array_filter(array_map('trim', explode(',', (string) ($project['technologies'] ?? ''))))), 0, 3); ?>
                                        <div class="ph-cover" aria-hidden="true">
                                            <span class="ph-dots"><i></i><i></i><i></i></span>
                                            <span class="ph-title"><?= e($titleFr); ?></span>
                                            <?php if ($phStack): ?><span class="ph-stack"><?= e(implode(' · ', $phStack)); ?></span><?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="project-meta">
                                    <span class="eyebrow"><?= bi(projectLabel(CATEGORY_LABELS, $project['category'], 'fr'), projectLabel(CATEGORY_LABELS, $project['category'], 'en')); ?></span>
                                    <span class="status-badge status-<?= e($projectStatus); ?>"><?= bi(projectLabel(PROJECT_STATUS_LABELS, $projectStatus, 'fr'), projectLabel(PROJECT_STATUS_LABELS, $projectStatus, 'en')); ?></span>
                                </div>

                                <h2 class="project-title"><?= bi($titleFr, $titleEn); ?></h2>
                                <p class="text-dim project-summary"><?= bi($project['short_description'], $project['short_description_en'] ?? ''); ?></p>

                                <?php
                                $techList = array_values(array_filter(array_map('trim', explode(',', (string) ($project['technologies'] ?? '')))));
                                $techShown = array_slice($techList, 0, 4);
                                $techMore = count($techList) - count($techShown);
                                ?>
                                <?php if ($techList): ?>
                                    <ul class="technology-pills" aria-label="Technologies" title="<?= e(implode(', ', $techList)); ?>">
                                        <?php foreach ($techShown as $technology): ?>
                                            <li class="technology-pill"><?= e($technology); ?></li>
                                        <?php endforeach; ?>
                                        <?php if ($techMore > 0): ?><li class="technology-pill is-more">+<?= $techMore; ?></li><?php endif; ?>
                                    </ul>
                                <?php endif; ?>

                                <?php if ($roleFr !== '' || $noteFr !== '' || $problemFr !== '' || $solutionFr !== ''): ?>
                                    <details class="project-details">
                                        <summary><?= bi('En savoir plus', 'Learn more'); ?></summary>
                                        <?php if ($roleFr !== ''): ?>
                                            <h3><?= bi('Mon rôle', 'My role'); ?></h3>
                                            <p><?= bi($roleFr, $roleEn); ?></p>
                                        <?php endif; ?>
                                        <?php if ($problemFr !== ''): ?>
                                            <h3><?= bi('Problème', 'Problem'); ?></h3>
                                            <p><?= bi($problemFr, $problemEn); ?></p>
                                        <?php endif; ?>
                                        <?php if ($solutionFr !== ''): ?>
                                            <h3><?= bi('Ce que j\'ai réalisé', 'What I built'); ?></h3>
                                            <p><?= bi($solutionFr, $solutionEn); ?></p>
                                        <?php endif; ?>
                                        <?php if ($noteFr !== ''): ?>
                                            <h3><?= bi('État', 'Status'); ?></h3>
                                            <p><?= linkify(bi($noteFr, $noteEn)); ?></p>
                                        <?php endif; ?>
                                        <?php if ($techMore > 0): ?>
                                            <h3><?= bi('Technologies', 'Technologies'); ?></h3>
                                            <p><?= e(implode(', ', $techList)); ?></p>
                                        <?php endif; ?>
                                    </details>
                                <?php endif; ?>

                                <?php if (isHttpUrl($project['project_url'] ?? '') || isHttpUrl($project['github_url'] ?? '')): ?>
                                    <div class="project-actions">
                                        <?php if (isHttpUrl($project['project_url'] ?? '')): ?>
                                            <a class="btn btn-primary" href="<?= e($project['project_url']); ?>" target="_blank" rel="noopener noreferrer"><?= bi('Voir le site', 'Visit site'); ?> ↗</a>
                                        <?php endif; ?>
                                        <?php if (isHttpUrl($project['github_url'] ?? '')): ?>
                                            <a class="btn btn-ghost" href="<?= e($project['github_url']); ?>" target="_blank" rel="noopener noreferrer"><?= bi('Code sur GitHub', 'Code on GitHub'); ?></a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php elseif (!$dbError): ?>
                    <div class="empty-state reveal reveal-up">
                        <p><?= bi('Les projets sont en cours de mise à jour.', 'Projects are being updated.'); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <div data-include="footer"></div>

    <script src="../assets/js/i18n.js"></script>
    <script src="../assets/js/includes.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
