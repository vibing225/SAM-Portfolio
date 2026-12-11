<?php

require_once __DIR__ . '/../config/app.php';

$host = (string) env('DB_HOST', '127.0.0.1');
$dbname = (string) env('DB_NAME', 'portfolio_db');
$user = (string) env('DB_USER', 'root');
$password = (string) env('DB_PASS', '');

require_once __DIR__ . '/../includes/DatabaseInstaller.php';

// Usage: php database/setup.php   (reads DB_* from .env)
// Creates the database if missing, the tables, applies the 2026-12 migration
// on an old database, and loads the real projects. Safe to run again.
try {
    foreach (DatabaseInstaller::install($host, $dbname, $user, $password) as $step) {
        echo "- {$step}\n";
    }
    echo "Database and tables are ready.\n";
} catch (Throwable $e) {
    echo 'Database setup failed: ' . $e->getMessage() . "\n";
    exit(1);
}
