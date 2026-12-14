<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once BASE_PATH . '/src/admin_layout.php';

if (!adminIsLoggedIn()) {
    redirect('login.php');
}

$pdo = getDbConnection();

$getValidator = Validator::make($_GET);
$getValidator->validate(['id' => 'nullable|int|min_val:1']);
$id = (int) $getValidator->get('id', 0);
$tech = null;

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM technologies WHERE id = :id LIMIT 1');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $tech = $stmt->fetch();
}

function slugify(string $text): string
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9-]+/i', '-', $slug);
    $slug = trim((string) $slug, '-');
    return $slug !== '' ? $slug : 'tech';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $postValidator = Validator::make($_POST);
    $schema = [
        'id' => 'nullable|int|min_val:0',
        'name' => 'required|string|min:1|max:100',
        'logo_url' => 'nullable|url|max:2048',
        'status' => 'required|in:active,inactive',
        'sort_order' => 'nullable|int|min_val:0|max_val:9999',
        'existing_logo_path' => 'nullable|string|max:255',
    ];

    if (!$postValidator->validate($schema)) {
        setFlash('error', $postValidator->firstError() ?? 'Veuillez corriger les erreurs du formulaire.');
        $redirectId = (int) $postValidator->get('id', 0);
        redirect('technology_form.php' . ($redirectId > 0 ? '?id=' . $redirectId : ''));
    }

    $id = (int) $postValidator->get('id', 0);
    $name = (string) $postValidator->get('name');
    $logoUrl = (string) ($postValidator->get('logo_url') ?? '');
    $status = (string) $postValidator->get('status', 'active');
    $sortOrder = (int) $postValidator->get('sort_order', 0);
    $logoPath = $postValidator->get('existing_logo_path');

    if (!empty($_FILES['logo']['name'])) {
        try {
            $newLogo = Validator::validateAndStoreFile(
                $_FILES['logo'],
                'tech',
                2 * 1024 * 1024,
                ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml']
            );
            if ($newLogo !== null) {
                if (!empty($logoPath)) {
                    Validator::safeDeleteUploadedFile((string)$logoPath);
                }
                $logoPath = $newLogo;
                $logoUrl = '';
            }
        } catch (RuntimeException $e) {
            setFlash('error', $e->getMessage());
            redirect('technology_form.php' . ($id > 0 ? '?id=' . $id : ''));
        }
    }

    $slug = slugify($name);

    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE technologies SET name = :name, slug = :slug, logo_path = :logo_path, logo_url = :logo_url, status = :status, sort_order = :sort_order WHERE id = :id');
        $stmt->execute([
            'name' => $name,
            'slug' => $slug,
            'logo_path' => $logoPath,
            'logo_url' => $logoUrl,
            'status' => $status,
            'sort_order' => $sortOrder,
            'id' => $id,
        ]);
        setFlash('success', 'Technologie mise à jour avec succès.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO technologies (name, slug, logo_path, logo_url, status, sort_order) VALUES (:name, :slug, :logo_path, :logo_url, :status, :sort_order)');
        $stmt->execute([
            'name' => $name,
            'slug' => $slug,
            'logo_path' => $logoPath,
            'logo_url' => $logoUrl,
            'status' => $status,
            'sort_order' => $sortOrder,
        ]);
        setFlash('success', 'Technologie ajoutée avec succès.');
    }

    redirect('technologies.php');
}

$v = static fn(string $key, string $default = ''): string => e((string) ($tech[$key] ?? $default));
$currentLogo = adminAssetUrl(!empty($tech['logo_url']) ? $tech['logo_url'] : ($tech['logo_path'] ?? ''));

adminLayoutStart(
    $tech ? 'Modifier la technologie' : 'Nouvelle technologie',
    'technologies',
    ['Admin' => 'dashboard.php', 'Technologies' => 'technologies.php', ($tech ? (string) $tech['name'] : 'Nouvelle') => null]
);
adminFlash(getFlash());
?>
    <form method="post" enctype="multipart/form-data" class="adm-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>" />
        <?php if ($tech): ?>
            <input type="hidden" name="id" value="<?= (int) $tech['id']; ?>" />
            <input type="hidden" name="existing_logo_path" value="<?= $v('logo_path'); ?>" />
        <?php endif; ?>

        <div class="adm-form-main">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div><h2>Technologie</h2><p>Affichée dans le carrousel et la page compétences.</p></div>
                </div>
                <div class="adm-card-body adm-fields">
                    <label class="field">
                        <span class="field-label">Nom <span class="req">*</span></span>
                        <input type="text" name="name" value="<?= $v('name'); ?>" required maxlength="100" placeholder="Laravel" />
                    </label>
                    <label class="field">
                        <span class="field-label">Ordre d'affichage</span>
                        <input type="number" name="sort_order" value="<?= (int) ($tech['sort_order'] ?? 0); ?>" min="0" max="9999" />
                    </label>
                    <label class="field full">
                        <span class="field-label">URL du logo</span>
                        <input type="url" name="logo_url" value="<?= $v('logo_url'); ?>" placeholder="https://cdn.jsdelivr.net/gh/devicons/…" />
                        <span class="field-hint">Ou envoyez un fichier à droite : le fichier remplace l'URL.</span>
                    </label>
                </div>
            </section>
        </div>

        <aside class="adm-form-side">
            <section class="adm-card">
                <div class="adm-card-head"><h2>Publication</h2></div>
                <div class="adm-card-body">
                    <label class="field">
                        <span class="field-label">Statut</span>
                        <select name="status">
                            <option value="active" <?= (($tech['status'] ?? 'active') === 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?= (($tech['status'] ?? 'active') === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </label>
                    <hr class="adm-divider" />
                    <div class="adm-save">
                        <button type="submit" class="a-btn a-btn-primary a-btn-block"><?= adminIcon('check'); ?><?= $tech ? 'Enregistrer' : 'Créer'; ?></button>
                        <a class="a-btn a-btn-quiet a-btn-block" href="technologies.php">Annuler</a>
                    </div>
                </div>
            </section>

            <section class="adm-card">
                <div class="adm-card-head"><h2>Logo</h2></div>
                <div class="adm-card-body">
                    <label class="adm-file">
                        <img class="adm-file-preview is-logo" <?= $currentLogo !== '' ? 'src="' . e($currentLogo) . '"' : 'hidden'; ?> alt="" />
                        <?= $currentLogo === '' ? adminIcon('image') : ''; ?>
                        <strong data-file-label><?= $currentLogo === '' ? 'Choisir un logo' : 'Remplacer le logo'; ?></strong>
                        <small>SVG, PNG, JPG ou WebP — 2 Mo max.</small>
                        <input type="file" name="logo" accept="image/svg+xml,image/png,image/jpeg,image/webp" />
                    </label>
                </div>
            </section>
        </aside>
    </form>
<?php adminLayoutEnd(); ?>
