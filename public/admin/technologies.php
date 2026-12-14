<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once BASE_PATH . '/src/admin_layout.php';

if (!adminIsLoggedIn()) {
    redirect('login.php');
}

$pdo = getDbConnection();
$stmt = $pdo->prepare('SELECT * FROM technologies ORDER BY sort_order ASC, name ASC');
$stmt->execute();
$techs = $stmt->fetchAll();
$flash = getFlash();

$active = count(array_filter($techs, static fn($t) => $t['status'] === 'active'));
$inactive = count($techs) - $active;

adminLayoutStart(
    'Technologies',
    'technologies',
    ['Admin' => 'dashboard.php', 'Technologies' => null],
    '<a class="a-btn a-btn-primary" href="technology_form.php">' . adminIcon('plus') . 'Nouvelle technologie</a>'
);
?>
    <?php adminFlash($flash); ?>

    <section class="adm-card" data-filter-table>
        <div class="adm-card-head">
            <div class="adm-tabs" role="group" aria-label="Filtrer les technologies">
                <button type="button" class="adm-tab is-active" data-filter="all" aria-pressed="true">Toutes <span class="count"><?= count($techs); ?></span></button>
                <button type="button" class="adm-tab" data-filter="active" aria-pressed="false">Actives <span class="count"><?= $active; ?></span></button>
                <button type="button" class="adm-tab" data-filter="inactive" aria-pressed="false">Inactives <span class="count"><?= $inactive; ?></span></button>
            </div>
            <label class="adm-search">
                <?= adminIcon('search'); ?>
                <input type="search" placeholder="Rechercher…" aria-label="Rechercher une technologie" data-search />
            </label>
        </div>

        <?php if ($techs): ?>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th class="col-num">Ordre</th>
                            <th>Technologie</th>
                            <th>Statut</th>
                            <th class="col-actions"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($techs as $tech): ?>
                            <?php
                            $isActive = $tech['status'] === 'active';
                            $logo = adminAssetUrl(!empty($tech['logo_url']) ? $tech['logo_url'] : ($tech['logo_path'] ?? ''));
                            $editUrl = 'technology_form.php?id=' . (int) $tech['id'];
                            ?>
                            <tr data-status="<?= $isActive ? 'active' : 'inactive'; ?>" data-text="<?= e(mb_strtolower($tech['name'] . ' ' . $tech['slug'])); ?>">
                                <td class="col-num" data-label="Ordre"><?= (int) $tech['sort_order']; ?></td>
                                <td class="col-main">
                                    <div class="adm-item">
                                        <span class="adm-thumb<?= $logo !== '' ? ' is-logo' : ''; ?>">
                                            <?php if ($logo !== ''): ?>
                                                <img src="<?= e($logo); ?>" alt="" loading="lazy" />
                                            <?php else: ?>
                                                <?= e(mb_strtoupper(mb_substr($tech['name'], 0, 1))); ?>
                                            <?php endif; ?>
                                        </span>
                                        <span class="adm-item-text">
                                            <a class="adm-item-title" href="<?= e($editUrl); ?>"><?= e($tech['name']); ?></a>
                                            <span class="adm-item-sub"><?= e($tech['slug']); ?></span>
                                        </span>
                                    </div>
                                </td>
                                <td data-label="Statut">
                                    <span class="badge <?= $isActive ? 'badge-ok' : 'badge-muted'; ?>"><?= $isActive ? 'Active' : 'Inactive'; ?></span>
                                </td>
                                <td class="col-actions">
                                    <div class="adm-row-actions">
                                        <a class="adm-icon-btn" href="<?= e($editUrl); ?>" title="Modifier" aria-label="Modifier <?= e($tech['name']); ?>"><?= adminIcon('edit'); ?></a>
                                        <form method="post" action="delete_technology.php" data-confirm="Supprimer « <?= e($tech['name']); ?> » ?">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>" />
                                            <input type="hidden" name="id" value="<?= (int) $tech['id']; ?>" />
                                            <button type="submit" class="adm-icon-btn is-danger" title="Supprimer" aria-label="Supprimer <?= e($tech['name']); ?>"><?= adminIcon('trash'); ?></button>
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
                <p>Aucune technologie ne correspond.</p>
            </div>
        <?php else: ?>
            <div class="adm-empty">
                <?= adminIcon('cpu'); ?>
                <p>Aucune technologie enregistrée.</p>
                <a class="a-btn a-btn-primary" href="technology_form.php"><?= adminIcon('plus'); ?>Ajouter une technologie</a>
            </div>
        <?php endif; ?>
    </section>
<?php adminLayoutEnd(); ?>
