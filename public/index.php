<?php
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Connexion PDO, créée une seule fois, à la première utilisation
Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../database/gargote.db'], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON'); // à refaire à chaque connexion
});

Flight::route('GET /', function () {
    Flight::redirect('/clients');
});

session_start();

require __DIR__ . '/../app/routes.php';

Flight::start();