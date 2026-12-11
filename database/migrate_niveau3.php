<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/services/MigrationNiveau3.php';
$pdo = new PDO('sqlite:' . DB_PATH, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$pdo->exec('PRAGMA foreign_keys = ON');
MigrationNiveau3::appliquer($pdo);
echo "Migration niveau 3 appliquée à " . DB_PATH . PHP_EOL;
