<?php
/**
 * Shared admin layout: <head>, sidebar, top bar and footer.
 * Every admin page calls adminLayoutStart() then adminLayoutEnd().
 */

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

/** URL for a stored upload path (relative to the site root) or an absolute URL, as seen from /admin/. */
function adminAssetUrl(?string $path): string
{
    $path = (string) $path;
    if ($path === '') {
        return '';
    }
    return preg_match('#^https?://#i', $path) ? $path : '../' . ltrim($path, '/');
}

/** Small inline SVG icons (stroke style, 24px grid). */
function adminIcon(string $name): string
{
    $paths = [
        'layers'  => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 13 9 5 9-5"/>',
        'cpu'     => '<rect x="5" y="5" width="14" height="14" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"/>',
        'external'=> '<path d="M14 4h6v6"/><path d="M20 4 10 14"/><path d="M19 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5"/>',
        'logout'  => '<path d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4"/><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/>',
        'plus'    => '<path d="M12 5v14M5 12h14"/>',
        'edit'    => '<path d="M4 20h4L19 9l-4-4L4 16v4Z"/><path d="m13.5 6.5 4 4"/>',
        'trash'   => '<path d="M4 7h16"/><path d="M10 11v6M14 11v6"/><path d="M6 7l1 13h10l1-13"/><path d="M9 7V4h6v3"/>',
        'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'star'    => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/>',
        'eye'     => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
        'file'    => '<path d="M14 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8l-5-5Z"/><path d="M14 3v5h5"/>',
        'check'   => '<path d="m5 12 5 5L20 7"/>',
        'alert'   => '<circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/>',
        'image'   => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-9 9"/>',
    ];
    $body = $paths[$name] ?? '';
    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
}

function adminHead(string $title, string $bodyClass = 'adm'): void
{
    ?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title><?= e($title); ?> · Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/tokens.css" />
    <link rel="stylesheet" href="../assets/css/admin.css" />
    <script src="../assets/js/admin.js" defer></script>
</head>
<body class="<?= e($bodyClass); ?>">
<?php
}

/**
 * @param string $active  'projects' | 'technologies'
 * @param array  $crumbs  [label => href|null]
 * @param string $actions HTML for the right side of the top bar
 */
function adminLayoutStart(string $title, string $active, array $crumbs = [], string $actions = ''): void
{
    adminHead($title);
    $user = (string) ($_SESSION['admin_user'] ?? 'admin');
    $nav = [
        'projects'     => ['dashboard.php', 'Projets', 'layers'],
        'technologies' => ['technologies.php', 'Technologies', 'cpu'],
    ];
    ?>
<a class="adm-skip" href="#adm-main">Aller au contenu</a>
<div class="adm-app">
    <aside class="adm-side" aria-label="Navigation admin">
        <a class="adm-brand" href="dashboard.php">
            <span class="adm-logo">AS</span>
            <span class="adm-brand-text"><strong>Portfolio</strong><small>Administration</small></span>
        </a>

        <nav class="adm-nav">
            <span class="adm-nav-label">Contenu</span>
            <?php foreach ($nav as $key => [$href, $label, $icon]): ?>
                <a href="<?= e($href); ?>" class="adm-nav-link<?= $key === $active ? ' is-active' : ''; ?>"<?= $key === $active ? ' aria-current="page"' : ''; ?>>
                    <?= adminIcon($icon); ?><span><?= e($label); ?></span>
                </a>
            <?php endforeach; ?>
            <span class="adm-nav-label">Site public</span>
            <a href="../index.html" class="adm-nav-link" target="_blank" rel="noopener">
                <?= adminIcon('external'); ?><span>Voir le site</span>
            </a>
            <a href="../projects/" class="adm-nav-link" target="_blank" rel="noopener">
                <?= adminIcon('eye'); ?><span>Page projets</span>
            </a>
        </nav>

        <div class="adm-user">
            <span class="adm-avatar"><?= e(strtoupper(mb_substr($user, 0, 1))); ?></span>
            <span class="adm-user-name"><?= e($user); ?><small>Connecté</small></span>
            <a class="adm-icon-btn" href="logout.php" title="Déconnexion" aria-label="Déconnexion"><?= adminIcon('logout'); ?></a>
        </div>
    </aside>

    <div class="adm-main">
        <header class="adm-top">
            <div class="adm-top-text">
                <?php if ($crumbs): ?>
                    <nav class="adm-crumbs" aria-label="Fil d'Ariane">
                        <?php $i = 0; foreach ($crumbs as $label => $href): $i++; ?>
                            <?php if ($href): ?><a href="<?= e($href); ?>"><?= e($label); ?></a><?php else: ?><span><?= e($label); ?></span><?php endif; ?>
                            <?php if ($i < count($crumbs)): ?><span class="sep">/</span><?php endif; ?>
                        <?php endforeach; ?>
                    </nav>
                <?php endif; ?>
                <h1 class="adm-title"><?= e($title); ?></h1>
            </div>
            <?php if ($actions !== ''): ?><div class="adm-top-actions"><?= $actions; ?></div><?php endif; ?>
        </header>

        <main id="adm-main" class="adm-content">
<?php
}

function adminFlash(?array $flash): void
{
    if (!$flash) {
        return;
    }
    $isError = ($flash['type'] ?? '') === 'error';
    ?>
    <div class="adm-flash <?= $isError ? 'is-error' : 'is-ok'; ?>" role="<?= $isError ? 'alert' : 'status'; ?>">
        <?= adminIcon($isError ? 'alert' : 'check'); ?>
        <span><?= e($flash['message'] ?? ''); ?></span>
        <button type="button" class="adm-flash-close" aria-label="Fermer" data-dismiss>&times;</button>
    </div>
<?php
}

function adminLayoutEnd(): void
{
    ?>
        </main>
    </div>
</div>
</body>
</html>
<?php
}
