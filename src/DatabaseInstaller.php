<?php

declare(strict_types=1);

/**
 * Creates / upgrades the portfolio database. Idempotent: safe to run on a
 * fresh server, on an old database (pre 2026-12 schema) or on an up-to-date one.
 *
 * Used by setup.php (first-launch wizard) and database/setup.php (CLI).
 */
final class DatabaseInstaller
{
    private const SQL_DIR = __DIR__ . '/../database';
    private const MIGRATION = 'migrations/2026-12_projects_bilingual.sql';
    private const SEED = 'seeds/projects_2026-12.sql';

    /** @return string[] human-readable steps that were run */
    public static function install(string $host, string $dbName, string $user, string $pass): array
    {
        if (preg_match('/^[A-Za-z0-9_$-]+$/', $dbName) !== 1) {
            throw new InvalidArgumentException('Nom de base de données invalide.');
        }

        $pdo = new PDO(sprintf('mysql:host=%s;charset=utf8mb4', $host), $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $steps = [];

        // On shared hosting (AlwaysData) the database already exists and the
        // user may not be allowed to create one: only try if it is missing.
        $exists = $pdo->prepare('SELECT 1 FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = :name');
        $exists->execute(['name' => $dbName]);
        if (!$exists->fetchColumn()) {
            $pdo->exec("CREATE DATABASE `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $steps[] = "Base `{$dbName}` créée";
        }
        $pdo->exec("USE `{$dbName}`");

        // schema.sql hardcodes CREATE DATABASE / USE portfolio_db: strip them so
        // the configured DB_NAME is always the one used.
        $schema = self::read('schema.sql');
        $schema = (string) preg_replace('/^\s*(CREATE DATABASE|USE)\b[^;]*;\s*$/mi', '', $schema);
        self::run($pdo, $schema);
        $steps[] = 'Tables vérifiées (schema.sql)';

        // Old database (before the 2026-12 columns): upgrade it.
        $col = $pdo->query("SHOW COLUMNS FROM projects LIKE 'project_status'")->fetch();
        if (!$col) {
            self::run($pdo, self::read(self::MIGRATION));
            $steps[] = 'Migration 2026-12 appliquée';
        }

        self::run($pdo, self::read(self::SEED));
        $steps[] = 'Projets chargés (' . self::SEED . ')';

        return $steps;
    }

    /** Runs a multi-statement SQL file and drains every result set. */
    private static function run(PDO $pdo, string $sql): void
    {
        $stmt = $pdo->query($sql);
        if ($stmt !== false) {
            do {
                // nothing to read; advancing surfaces errors from later statements
            } while ($stmt->nextRowset());
            $stmt->closeCursor();
        }
    }

    private static function read(string $file): string
    {
        $sql = file_get_contents(self::SQL_DIR . '/' . $file);
        if ($sql === false || trim($sql) === '') {
            throw new RuntimeException("Fichier SQL introuvable : database/{$file}");
        }
        return $sql;
    }
}
