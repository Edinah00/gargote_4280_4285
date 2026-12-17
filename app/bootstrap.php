<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

session_start();

Flight::register('db', 'PDO', array(
    'sqlite:' . DB_PATH,
    null,
    null,
    array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    )
), function ($pdo) {
    // clés étrangères désactivées par défaut dans SQLite
    $pdo->exec('PRAGMA foreign_keys = ON');
});

Flight::set('flight.views.path', __DIR__ . '/views');
require_once __DIR__ . '/controllers/Autorisation.php';
Flight::before('start', function () {
    Autorisation::verifier();
});
require_once __DIR__ . '/routes.php';
