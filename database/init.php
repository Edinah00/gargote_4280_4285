<?php
// usage : php database/init.php
require_once __DIR__ . '/../app/config.php';

$pdo = new PDO('sqlite:' . DB_PATH);
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));

// TODO: insérer un compte admin de départ (mot de passe avec password_hash)

echo "Base créée : " . DB_PATH . "\n";
