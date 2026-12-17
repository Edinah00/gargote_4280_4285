<?php
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/helpers.php';
date_default_timezone_set('Indian/Antananarivo');

Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Connexion PDO, créée une seule fois, à la première utilisation
Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../database/gargote.db'], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON'); // à refaire à chaque connexion
});

Flight::route('GET /', function () {
    Flight::render('accueil', ['base' => rtrim(Flight::request()->base, '/')]);
});

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/../app/erreurs.php';

require_once __DIR__ . '/../app/controllers/Autorisation.php';
Flight::before('start', [Autorisation::class, 'verifier']);

require __DIR__ . '/../app/routes.php';

ob_start();
Flight::start();
