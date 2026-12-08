<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/ClientLectureController.php';
require_once __DIR__ . '/erreurs.php';

// Routes de lecture (Mpiaro)
Flight::route('GET /clients', [new ClientLectureController(), 'liste']);
// avant la route /clients/@id de Mpiaro
Flight::route('GET /clients/nouveau', [new ClientController(), 'nouveau']);
Flight::route('POST /clients', [new ClientController(), 'creer']);
Flight::route('GET /clients/@id:[0-9]+', [new ClientLectureController(), 'detail']);