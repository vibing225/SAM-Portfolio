<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once BASE_PATH . '/src/admin_layout.php';

if (!adminIsLoggedIn()) {
    redirect('login.php');
}

$pdo = getDbConnection();
$projectsStmt = $pdo->prepare('SELECT * FROM projects ORDER BY display_order ASC, created_at DESC');
$projectsStmt->execute();
$projects = $projectsStmt->fetchAll();

$techCount = (int) $pdo->query('SELECT COUNT(*) FROM technologies')->fetchColumn();

$flash = getFlash();

$published = count(array_filter($projects, static fn($p) => $p['status'] === 'published'));
$drafts = count($projects) - $published;
$featured = count(array_filter($projects, static fn($p) => (int) $p['featured'] === 1));

$progressTone = [
    'completed' => 'badge-ok',
    'near-completion' => 'badge-info',
    'in-progress' => 'badge-warn',
];

adminLayoutStart(
    'Projets',
    'projects',
    ['Admin' => 'dashboard.php', 'Projets' => null],
    '<a class="a-btn a-btn-primary" href="project_form.php">' . adminIcon('plus') . 'Nouveau projet</a>'
);
?>
    <?php adminFlash($flash); ?>

    <section class="adm-stats" aria-label="Résumé">
        <div class="adm-stat">
            <span class="adm-stat-icon tone-accent"><?= adminIcon('layers'); ?></span>
            <span><span class="adm-stat-num"><?= count($projects); ?></span><span class="adm-stat-label">Projets au total</span></span>
        </div>
        <div class="adm-stat">
            <span class="adm-stat-icon tone-ok"><?= adminIcon('eye'); ?></span>
            <span><span class="adm-stat-num"><?= $published; ?></span><span class="adm-stat-label">Publiés</span></span>
        </div>
        <div class="adm-stat">
            <span class="adm-stat-icon"><?= adminIcon('file'); ?></span>
            <span><span class="adm-stat-num"><?= $drafts; ?></span><span class="adm-stat-label">Brouillons</span></span>
        </div>
        <div class="adm-stat">
            <span class="adm-stat-icon tone-info"><?= adminIcon('cpu'); ?></span>
            <span><span class="adm-stat-num"><?= $techCount; ?></span><span class="adm-stat-label">Technologies</span></span>
        </div>
    </section>

    <section class="adm-card" data-filter-table>
        <div class="adm-card-head">
            <div class="adm-tabs" role="group" aria-label="Filtrer les projets">
                <button type="button" class="adm-tab is-active" data-filter="all" aria-pressed="true">Tous <span class="count"><?= count($projects); ?></span></button>
                <button type="button" class="adm-tab" data-filter="published" aria-pressed="false">Publiés <span class="count"><?= $published; ?></span></button>
                <button type="button" class="adm-tab" data-filter="draft" aria-pressed="false">Brouillons <span class="count"><?= $drafts; ?></span></button>
                <button type="button" class="adm-tab" data-filter="featured" aria-pressed="false">En avant <span class="count"><?= $featured; ?></span></button>
            </div>
            <label class="adm-search">
                <?= adminIcon('search'); ?>
                <input type="search" placeholder="Rechercher un projet…" aria-label="Rechercher un projet" data-search />
            </label>
        </div>

        <?php if ($projects): ?>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th class="col-num">Ordre</th>
                            <th>Projet</th>
                            <th>Catégorie</th>
                            <th>Publication</th>
                            <th>Avancement</th>
                            <th class="col-actions"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $project): ?>
                            <?php
                            $isPublished = $project['status'] === 'published';
                            $isFeatured = (int) $project['featured'] === 1;
                            $category = projectLabel(CATEGORY_LABELS, $project['category'], 'fr');
                            $progressKey = (string) ($project['project_status'] ?? '');
                            $img = adminAssetUrl($project['image_path'] ?? '');
                            $statusTokens = ($isPublished ? 'published' : 'draft') . ($isFeatured ? ' featured' : '');
                            $searchText = mb_strtolower($project['title'] . ' ' . ($project['title_en'] ?? '') . ' ' . $project['slug'] . ' ' . $category . ' ' . ($project['technologies'] ?? ''));
                            $editUrl = 'project_form.php?id=' . (int) $project['id'];
                            ?>
                            <tr data-status="<?= e($statusTokens); ?>" data-text="<?= e($searchText); ?>">
                                <td class="col-num" data-label="Ordre"><?= (int) ($project['display_order'] ?? 0); ?></td>
                                <td class="col-main">
                                    <div class="adm-item">
                                        <span class="adm-thumb">
                                            <?php if ($img !== ''): ?>
                                                <img src="<?= e($img); ?>" alt="" loading="lazy" />
                                            <?php else: ?>
                                                <?= e(mb_strtoupper(mb_substr($project['title'], 0, 1))); ?>
                                            <?php endif; ?>
                                        </span>
                                        <span class="adm-item-text">
                                            <a class="adm-item-title" href="<?= e($editUrl); ?>">
                                                <?= e($project['title']); ?>
                                                <?php if ($isFeatured): ?><span title="Mis en avant"><?= adminIcon('star'); ?></span><?php endif; ?>
                                            </a>
                                            <span class="adm-item-sub"><?= e($project['technologies'] ?: $project['slug']); ?></span>
                                        </span>
                                    </div>
                                </td>
                                <td class="cell-dim" data-label="Catégorie"><?= e($category); ?></td>
                                <td data-label="Publication">
                                    <span class="badge <?= $isPublished ? 'badge-ok' : 'badge-muted'; ?>"><?= $isPublished ? 'Publié' : 'Brouillon'; ?></span>
                                </td>
                                <td data-label="Avancement">
                                    <span class="badge <?= e($progressTone[$progressKey] ?? 'badge-muted'); ?>"><?= e(projectLabel(PROJECT_STATUS_LABELS, $progressKey, 'fr')); ?></span>
                                </td>
                                <td class="col-actions">
                                    <div class="adm-row-actions">
                                        <?php if (!empty($project['project_url'])): ?>
                                            <a class="adm-icon-btn" href="<?= e($project['project_url']); ?>" target="_blank" rel="noopener" title="Ouvrir le projet" aria-label="Ouvrir <?= e($project['title']); ?>"><?= adminIcon('external'); ?></a>
                                        <?php endif; ?>
                                        <a class="adm-icon-btn" href="<?= e($editUrl); ?>" title="Modifier" aria-label="Modifier <?= e($project['title']); ?>"><?= adminIcon('edit'); ?></a>
                                        <form method="post" action="delete_project.php" data-confirm="Supprimer « <?= e($project['title']); ?> » ? Cette action est définitive.">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>" />
                                            <input type="hidden" name="id" value="<?= (int) $project['id']; ?>" />
                                            <button type="submit" class="adm-icon-btn is-danger" title="Supprimer" aria-label="Supprimer <?= e($project['title']); ?>"><?= adminIcon('trash'); ?></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="adm-empty adm-no-match">
                <?= adminIcon('search'); ?>
                <p>Aucun projet ne correspond à ce filtre.</p>
            </div>
        <?php else: ?>
            <div class="adm-empty">
                <?= adminIcon('layers'); ?>
                <p>Aucun projet pour le moment.</p>
                <a class="a-btn a-btn-primary" href="project_form.php"><?= adminIcon('plus'); ?>Ajouter le premier projet</a>
            </div>
        <?php endif; ?>
    </section>
<?php adminLayoutEnd(); ?>
