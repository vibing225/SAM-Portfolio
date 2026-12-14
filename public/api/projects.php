<?php
require_once __DIR__ . '/../../config/db.php';

enforceSecurityHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['projects' => [], 'error' => 'Method not allowed.']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

$queryValidator = Validator::make($_GET);
$queryValidator->validate([
    'featured' => 'nullable|bool',
    'limit' => 'nullable|int|min_val:1|max_val:12',
]);

$featuredOnly = (bool) $queryValidator->get('featured', false);
$limit = (int) $queryValidator->get('limit', 3);

try {
    $pdo = getDbConnection();

    $sql = 'SELECT * FROM projects WHERE status = :status';

    if ($featuredOnly) {
        $sql .= ' AND featured = 1';
    }

    $sql .= ' ORDER BY display_order ASC, featured DESC, created_at DESC LIMIT :limit';

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':status', 'published', PDO::PARAM_STR);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $projects = $stmt->fetchAll();

    $normalizeImagePath = static function (?string $value): string {
        $path = trim((string) ($value ?? ''));
        if ($path === '') {
            return '';
        }

        if (preg_match('#^https?://#i', $path) === 1) {
            return $path;
        }

        // Relative to the site root (the API is called from index.html), so it also works from a sub-folder.
        return ltrim($path, '/');
    };

    echo json_encode([
        'projects' => array_map(static function (array $project) use ($normalizeImagePath): array {
            $fr = static fn(string $col): string => trim((string) ($project[$col] ?? ''));
            $en = static fn(string $col, string $fallback): string => trim((string) ($project[$col] ?? '')) !== ''
                ? trim((string) $project[$col])
                : trim((string) ($project[$fallback] ?? ''));

            return [
                'id' => (int) ($project['id'] ?? 0),
                'slug' => (string) ($project['slug'] ?? ''),
                'category' => (string) ($project['category'] ?? ''),
                'category_label' => [
                    'fr' => projectLabel(CATEGORY_LABELS, $project['category'] ?? '', 'fr'),
                    'en' => projectLabel(CATEGORY_LABELS, $project['category'] ?? '', 'en'),
                ],
                'project_status' => (string) ($project['project_status'] ?? ''),
                'project_status_label' => [
                    'fr' => projectLabel(PROJECT_STATUS_LABELS, $project['project_status'] ?? '', 'fr'),
                    'en' => projectLabel(PROJECT_STATUS_LABELS, $project['project_status'] ?? '', 'en'),
                ],
                'title' => ['fr' => $fr('title'), 'en' => $en('title_en', 'title')],
                'short_description' => ['fr' => $fr('short_description'), 'en' => $en('short_description_en', 'short_description')],
                'role' => ['fr' => $fr('role_fr'), 'en' => $en('role_en', 'role_fr')],
                'technologies' => (string) ($project['technologies'] ?? ''),
                'project_url' => (string) ($project['project_url'] ?? ''),
                'github_url' => (string) ($project['github_url'] ?? ''),
                'image_path' => $normalizeImagePath($project['image_path'] ?? ''),
                'featured' => (bool) ($project['featured'] ?? false),
            ];
        }, $projects),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['projects' => [], 'error' => 'Unable to load projects.']);
}
