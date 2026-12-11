<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

if (!adminIsLoggedIn()) {
    redirect('login.php');
}

$pdo = getDbConnection();
$projectsStmt = $pdo->prepare('SELECT * FROM projects ORDER BY display_order ASC, created_at DESC');
$projectsStmt->execute();
$projects = $projectsStmt->fetchAll();

$techStmt = $pdo->prepare('SELECT * FROM technologies ORDER BY sort_order ASC, name ASC');
$techStmt->execute();
$techRows = $techStmt->fetchAll();

$flash = getFlash();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../css/tokens.css" />
    <link rel="stylesheet" href="../css/base.css" />
    <link rel="stylesheet" href="../css/components.css" />
    <link rel="stylesheet" href="../css/admin.css" />
</head>
<body class="admin-page">
    <header class="site-nav">
        <div class="container nav-shell">
            <a class="brand" href="../index.html">Alpha Moussa <span>Sow</span> <span class="tag tag-dim" style="margin-left:8px;">admin</span></a>
            <div class="admin-actions">
                <a class="btn btn-ghost btn-sm" href="logout.php">Déconnexion</a>
            </div>
        </div>
    </header>

    <main id="main" class="admin-shell">
        <div class="admin-hero">
            <div>
                <span class="eyebrow">Dashboard</span>
                <h1 class="admin-title">Gestion du portfolio</h1>
                <p class="admin-subtitle">Ajoutez, modifiez et organisez les contenus visibles sur le site.</p>
            </div>
        </div>

        <div class="admin-stats">
            <div class="stat-card">
                <span class="stat-number"><?= count($projects); ?></span>
                <span class="stat-label">Projets</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?= count($techRows); ?></span>
                <span class="stat-label">Technologies</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?= count(array_filter($projects, static fn($p) => (int) $p['featured'] === 1)); ?></span>
                <span class="stat-label">En avant</span>
            </div>
        </div>

        <section class="admin-panel panel-box">
            <div class="panel-header">
                <h2>Projets</h2>
                <div class="panel-tools">
                    <a class="btn btn-primary btn-sm" href="project_form.php">+ Nouveau projet</a>
                    <a class="btn btn-ghost btn-sm" href="technologies.php">Technologies</a>
                    <a class="btn btn-ghost btn-sm" href="../index.html" target="_blank" rel="noopener">Voir le site ↗</a>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success'; ?>">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th class="col-order">#</th>
                            <th>Titre</th>
                            <th>Catégorie</th>
                            <th>Publication</th>
                            <th>Avancement</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($projects): ?>
                            <?php foreach ($projects as $project): ?>
                                <?php $isPublished = $project['status'] === 'published'; ?>
                                <tr>
                                    <td class="col-order" data-label="Ordre"><?= (int) ($project['display_order'] ?? 0); ?></td>
                                    <td data-label="Titre"><strong><?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                    <td data-label="Catégorie"><?= htmlspecialchars(projectLabel(CATEGORY_LABELS, $project['category'], 'fr'), ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td data-label="Publication">
                                        <span class="pill <?= $isPublished ? 'pill-ok' : 'pill-muted'; ?>"><?= $isPublished ? 'Publié' : 'Brouillon'; ?></span>
                                        <?php if (!empty($project['featured'])): ?><span class="pill pill-accent">En avant</span><?php endif; ?>
                                    </td>
                                    <td data-label="Avancement"><?= htmlspecialchars(projectLabel(PROJECT_STATUS_LABELS, $project['project_status'] ?? '', 'fr'), ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="col-actions" data-label="Actions">
                                        <div class="short-actions">
                                            <a class="btn btn-ghost btn-sm" href="project_form.php?id=<?= (int) $project['id']; ?>">Modifier</a>
                                            <form method="post" action="delete_project.php" onsubmit="return confirm('Supprimer ce projet ?');">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8'); ?>" />
                                                <input type="hidden" name="id" value="<?= (int) $project['id']; ?>" />
                                                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="empty-row">Aucun projet enregistré pour le moment.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
