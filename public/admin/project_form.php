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
$project = null;

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = :id LIMIT 1');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $project = $stmt->fetch();
}

function makeSlug(string $text): string
{
    $ascii = function_exists('iconv') ? @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) : false;
    $slug = strtolower(trim($ascii !== false ? $ascii : $text));
    $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
    $slug = trim((string) $slug, '-');
    return $slug !== '' ? $slug : 'projet';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $postValidator = Validator::make($_POST);
    $schema = [
        'id' => 'nullable|int|min_val:0',
        'title' => 'required|string|min:2|max:150',
        'title_en' => 'nullable|string|max:150',
        'short_description_en' => 'nullable|string|max:500',
        'description_en' => 'nullable|string|max:10000',
        'problem_fr' => 'nullable|string|max:5000',
        'problem_en' => 'nullable|string|max:5000',
        'solution_fr' => 'nullable|string|max:5000',
        'solution_en' => 'nullable|string|max:5000',
        'role_fr' => 'nullable|string|max:255',
        'role_en' => 'nullable|string|max:255',
        'project_status' => 'required|in:' . implode(',', ALLOWED_PROJECT_STATUSES),
        'display_order' => 'nullable|int|min_val:0|max_val:9999',
        'category' => 'required|in:' . implode(',', ALLOWED_CATEGORIES),
        'short_description' => 'required|string|min:3|max:500',
        'description' => 'required|string|min:3|max:10000',
        'technologies' => 'nullable|string|max:255',
        'project_url' => 'nullable|url|max:2048',
        'github_url' => 'nullable|url|max:2048',
        'status' => 'required|in:draft,published',
        'featured' => 'nullable|bool',
        'existing_image' => 'nullable|string|max:255',
    ];

    if (!$postValidator->validate($schema)) {
        setFlash('error', $postValidator->firstError() ?? 'Veuillez corriger les erreurs du formulaire.');
        $redirectId = (int) $postValidator->get('id', 0);
        redirect('project_form.php' . ($redirectId > 0 ? '?id=' . $redirectId : ''));
    }

    $id = (int) $postValidator->get('id', 0);
    $title = (string) $postValidator->get('title');
    $category = (string) $postValidator->get('category', 'other');
    $short_description = (string) $postValidator->get('short_description');
    $description = (string) $postValidator->get('description');
    $technologies = (string) ($postValidator->get('technologies') ?? '');
    $project_url = $postValidator->get('project_url');
    $github_url = $postValidator->get('github_url');
    $status = (string) $postValidator->get('status', 'published');
    $featured = !empty($_POST['featured']) ? 1 : 0;
    $imagePath = $postValidator->get('existing_image');

    try {
        if (!empty($_FILES['image']['name'])) {
            $newImage = Validator::validateAndStoreFile(
                $_FILES['image'],
                'projects',
                2 * 1024 * 1024,
                ['image/jpeg', 'image/png', 'image/webp']
            );
            if ($newImage !== null) {
                // Remove old image if replaced
                if (!empty($imagePath)) {
                    Validator::safeDeleteUploadedFile((string)$imagePath);
                }
                $imagePath = $newImage;
            }
        }
    } catch (RuntimeException $e) {
        setFlash('error', $e->getMessage());
        redirect('project_form.php' . ($id > 0 ? '?id=' . $id : ''));
    }

    $slug = makeSlug($title);
    if ($id > 0) {
        // Keep the existing slug on edit: it is the stable key used by the SQL seed files.
        $slugStmt = $pdo->prepare('SELECT slug FROM projects WHERE id = :id LIMIT 1');
        $slugStmt->execute(['id' => $id]);
        $existingSlug = $slugStmt->fetchColumn();
        if (is_string($existingSlug) && $existingSlug !== '') {
            $slug = $existingSlug;
        }
    }
    $data = [
        'title' => $title,
        'title_en' => $postValidator->get('title_en'),
        'short_description_en' => $postValidator->get('short_description_en'),
        'description_en' => $postValidator->get('description_en'),
        'problem_fr' => $postValidator->get('problem_fr'),
        'problem_en' => $postValidator->get('problem_en'),
        'solution_fr' => $postValidator->get('solution_fr'),
        'solution_en' => $postValidator->get('solution_en'),
        'role_fr' => $postValidator->get('role_fr'),
        'role_en' => $postValidator->get('role_en'),
        'project_status' => (string) $postValidator->get('project_status', 'completed'),
        'display_order' => (int) ($postValidator->get('display_order') ?? 100),
        'slug' => $slug,
        'category' => $category,
        'short_description' => $short_description,
        'description' => $description,
        'technologies' => $technologies,
        'project_url' => $project_url,
        'github_url' => $github_url,
        'image_path' => $imagePath,
        'status' => $status,
        'featured' => $featured,
    ];

    if ($id > 0) {
        $sql = 'UPDATE projects SET title = :title, slug = :slug, category = :category, short_description = :short_description, description = :description, technologies = :technologies, project_url = :project_url, github_url = :github_url, image_path = :image_path, status = :status, featured = :featured, title_en = :title_en, short_description_en = :short_description_en, description_en = :description_en, problem_fr = :problem_fr, problem_en = :problem_en, solution_fr = :solution_fr, solution_en = :solution_en, role_fr = :role_fr, role_en = :role_en, project_status = :project_status, display_order = :display_order WHERE id = :id';
        $data['id'] = $id;
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        setFlash('success', 'Projet mis à jour avec succès.');
    } else {
        $sql = 'INSERT INTO projects (title, slug, category, short_description, description, technologies, project_url, github_url, image_path, status, featured, title_en, short_description_en, description_en, problem_fr, problem_en, solution_fr, solution_en, role_fr, role_en, project_status, display_order) VALUES (:title, :slug, :category, :short_description, :description, :technologies, :project_url, :github_url, :image_path, :status, :featured, :title_en, :short_description_en, :description_en, :problem_fr, :problem_en, :solution_fr, :solution_en, :role_fr, :role_en, :project_status, :display_order)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        setFlash('success', 'Projet ajouté avec succès.');
    }

    redirect('dashboard.php');
}

$v = static fn(string $key, string $default = ''): string => e((string) ($project[$key] ?? $default));
$enMissing = static fn(array $keys): bool => $project && array_filter($keys, static fn($k) => trim((string) ($project[$k] ?? '')) === '') !== [];
$pageTitle = $project ? 'Modifier le projet' : 'Nouveau projet';
$currentImage = adminAssetUrl($project['image_path'] ?? '');

adminLayoutStart(
    $pageTitle,
    'projects',
    ['Admin' => 'dashboard.php', 'Projets' => 'dashboard.php', ($project ? (string) $project['title'] : 'Nouveau') => null]
);
adminFlash(getFlash());
?>
    <form method="post" enctype="multipart/form-data" class="adm-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>" />
        <?php if ($project): ?>
            <input type="hidden" name="id" value="<?= (int) $project['id']; ?>" />
            <input type="hidden" name="existing_image" value="<?= $v('image_path'); ?>" />
        <?php endif; ?>

        <div class="adm-form-main">
            <section class="adm-card">
                <div class="adm-card-head">
                    <div><h2>Informations générales</h2><p>Ce qui apparaît sur la carte du projet.</p></div>
                </div>
                <div class="adm-card-body adm-fields">
                    <label class="field">
                        <span class="field-label">Titre (FR) <span class="req">*</span></span>
                        <input type="text" name="title" value="<?= $v('title'); ?>" required maxlength="150" />
                    </label>
                    <label class="field">
                        <span class="field-label">Titre (EN)</span>
                        <input type="text" name="title_en" value="<?= $v('title_en'); ?>" maxlength="150" placeholder="Laisser vide = titre FR" />
                    </label>
                    <label class="field">
                        <span class="field-label">Catégorie</span>
                        <select name="category">
                            <?php foreach (ALLOWED_CATEGORIES as $category): ?>
                                <option value="<?= e($category); ?>" <?= (($project['category'] ?? 'other') === $category) ? 'selected' : ''; ?>><?= e(projectLabel(CATEGORY_LABELS, $category, 'fr')); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="field">
                        <span class="field-label">Technologies</span>
                        <input type="text" name="technologies" value="<?= $v('technologies'); ?>" placeholder="PHP, MySQL, JavaScript" maxlength="255" />
                        <span class="field-hint">Séparées par des virgules.</span>
                    </label>
                </div>
            </section>

            <section class="adm-card" data-lang-group>
                <div class="adm-card-head">
                    <div><h2>Présentation</h2><p>Résumé court et note de contexte.</p></div>
                    <div class="adm-lang-switch" role="group" aria-label="Langue">
                        <button type="button" class="is-active" data-lang-btn="fr" aria-pressed="true">FR</button>
                        <button type="button" data-lang-btn="en" aria-pressed="false">EN<?php if ($enMissing(['short_description_en', 'description_en'])): ?><span class="dot" title="Traduction incomplète"></span><?php endif; ?></button>
                    </div>
                </div>
                <div class="adm-card-body adm-fields one" data-lang-pane="fr">
                    <label class="field">
                        <span class="field-label">Description courte <span class="req">*</span></span>
                        <textarea name="short_description" rows="3" required maxlength="500"><?= $v('short_description'); ?></textarea>
                    </label>
                    <label class="field">
                        <span class="field-label">Note / contexte <span class="req">*</span></span>
                        <textarea name="description" rows="3" required><?= $v('description'); ?></textarea>
                        <span class="field-hint">État du projet, lien, précision utile.</span>
                    </label>
                </div>
                <div class="adm-card-body adm-fields one" data-lang-pane="en" hidden>
                    <label class="field">
                        <span class="field-label">Short description</span>
                        <textarea name="short_description_en" rows="3" maxlength="500"><?= $v('short_description_en'); ?></textarea>
                    </label>
                    <label class="field">
                        <span class="field-label">Note / context</span>
                        <textarea name="description_en" rows="3"><?= $v('description_en'); ?></textarea>
                    </label>
                </div>
            </section>

            <section class="adm-card" data-lang-group>
                <div class="adm-card-head">
                    <div><h2>Étude de cas</h2><p>Mon rôle, le problème et la solution.</p></div>
                    <div class="adm-lang-switch" role="group" aria-label="Langue">
                        <button type="button" class="is-active" data-lang-btn="fr" aria-pressed="true">FR</button>
                        <button type="button" data-lang-btn="en" aria-pressed="false">EN<?php if ($enMissing(['role_en', 'problem_en', 'solution_en'])): ?><span class="dot" title="Traduction incomplète"></span><?php endif; ?></button>
                    </div>
                </div>
                <div class="adm-card-body adm-fields one" data-lang-pane="fr">
                    <label class="field">
                        <span class="field-label">Mon rôle</span>
                        <input type="text" name="role_fr" value="<?= $v('role_fr'); ?>" maxlength="255" placeholder="Développeur solo, chef de projet…" />
                    </label>
                    <label class="field">
                        <span class="field-label">Problème</span>
                        <textarea name="problem_fr" rows="3"><?= $v('problem_fr'); ?></textarea>
                    </label>
                    <label class="field">
                        <span class="field-label">Solution</span>
                        <textarea name="solution_fr" rows="5"><?= $v('solution_fr'); ?></textarea>
                    </label>
                </div>
                <div class="adm-card-body adm-fields one" data-lang-pane="en" hidden>
                    <label class="field">
                        <span class="field-label">My role</span>
                        <input type="text" name="role_en" value="<?= $v('role_en'); ?>" maxlength="255" />
                    </label>
                    <label class="field">
                        <span class="field-label">Problem</span>
                        <textarea name="problem_en" rows="3"><?= $v('problem_en'); ?></textarea>
                    </label>
                    <label class="field">
                        <span class="field-label">Solution</span>
                        <textarea name="solution_en" rows="5"><?= $v('solution_en'); ?></textarea>
                    </label>
                </div>
            </section>

            <section class="adm-card">
                <div class="adm-card-head">
                    <div><h2>Liens</h2><p>Optionnels — affichés seulement s'ils sont remplis.</p></div>
                </div>
                <div class="adm-card-body adm-fields">
                    <label class="field">
                        <span class="field-label">Lien du projet</span>
                        <input type="url" name="project_url" value="<?= $v('project_url'); ?>" placeholder="https://…" />
                    </label>
                    <label class="field">
                        <span class="field-label">Lien GitHub</span>
                        <input type="url" name="github_url" value="<?= $v('github_url'); ?>" placeholder="https://github.com/…" />
                    </label>
                </div>
            </section>
        </div>

        <aside class="adm-form-side">
            <section class="adm-card">
                <div class="adm-card-head"><h2>Publication</h2></div>
                <div class="adm-card-body">
                    <div class="adm-fields one">
                        <label class="field">
                            <span class="field-label">Visibilité</span>
                            <select name="status">
                                <option value="published" <?= (($project['status'] ?? 'published') === 'published') ? 'selected' : ''; ?>>Publié</option>
                                <option value="draft" <?= (($project['status'] ?? 'published') === 'draft') ? 'selected' : ''; ?>>Brouillon</option>
                            </select>
                        </label>
                        <label class="field">
                            <span class="field-label">Avancement réel</span>
                            <select name="project_status">
                                <?php foreach (ALLOWED_PROJECT_STATUSES as $projectStatus): ?>
                                    <option value="<?= e($projectStatus); ?>" <?= (($project['project_status'] ?? 'completed') === $projectStatus) ? 'selected' : ''; ?>><?= e(projectLabel(PROJECT_STATUS_LABELS, $projectStatus, 'fr')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="field">
                            <span class="field-label">Ordre d'affichage</span>
                            <input type="number" name="display_order" min="0" max="9999" value="<?= (int) ($project['display_order'] ?? 100); ?>" />
                            <span class="field-hint">1 = affiché en premier.</span>
                        </label>
                    </div>

                    <hr class="adm-divider" />

                    <label class="adm-toggle">
                        <span class="adm-toggle-text">
                            <strong>Mettre en avant</strong>
                            <small>Affiché sur la page d'accueil.</small>
                        </span>
                        <input type="checkbox" name="featured" value="1" <?= !empty($project['featured']) ? 'checked' : ''; ?> />
                        <span class="adm-switch" aria-hidden="true"></span>
                    </label>

                    <hr class="adm-divider" />

                    <div class="adm-save">
                        <button type="submit" class="a-btn a-btn-primary a-btn-block"><?= adminIcon('check'); ?><?= $project ? 'Enregistrer' : 'Créer le projet'; ?></button>
                        <a class="a-btn a-btn-quiet a-btn-block" href="dashboard.php">Annuler</a>
                    </div>

                    <?php if ($project): ?>
                        <hr class="adm-divider" />
                        <ul class="adm-meta">
                            <li><span>Slug</span><span><?= $v('slug'); ?></span></li>
                            <?php if (!empty($project['updated_at'])): ?><li><span>Modifié</span><span><?= e(date('d/m/Y H:i', strtotime((string) $project['updated_at']))); ?></span></li><?php endif; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </section>

            <section class="adm-card">
                <div class="adm-card-head"><h2>Image</h2></div>
                <div class="adm-card-body">
                    <label class="adm-file">
                        <img class="adm-file-preview" <?= $currentImage !== '' ? 'src="' . e($currentImage) . '"' : 'hidden'; ?> alt="" />
                        <?= $currentImage === '' ? adminIcon('image') : ''; ?>
                        <strong data-file-label><?= $currentImage === '' ? 'Choisir une image' : 'Remplacer l\'image'; ?></strong>
                        <small>JPG, PNG ou WebP — 2 Mo max.</small>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" />
                    </label>
                </div>
            </section>
        </aside>
    </form>
<?php adminLayoutEnd(); ?>
