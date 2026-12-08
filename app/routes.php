<?php
<<<<<<< HEAD
// require_once __DIR__ . '/controllers/AuthController.php';
// require_once __DIR__ . '/controllers/TacheController.php';
// require_once __DIR__ . '/services/Validator.php';
// require_once __DIR__ . '/services/UserService.php';
// require_once __DIR__ . '/services/Auth.php';
// require_once __DIR__ . '/repositories/UserRepository.php';
// require_once __DIR__ . '/repositories/TacheRepository.php';

// authentification
// Flight::route('GET /register', ['AuthController', 'showRegister']);
// Flight::route('POST /register', ['AuthController', 'postRegister']);
// Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);
// Flight::route('GET /login', ['AuthController', 'showLogin']);
// Flight::route('POST /login', ['AuthController', 'postLogin']);
// Flight::route('GET /logout', ['AuthController', 'logout']);
// Flight::route('GET /mot-de-passe-oublie', ['AuthController', 'forgotPassword']);

// // profil
// Flight::route('GET /profil', ['AuthController', 'showProfil']);
// Flight::route('POST /profil', ['AuthController', 'postProfil']);
// Flight::route('POST /profil/password', ['AuthController', 'postPassword']);

// // tâches
// Flight::route('GET /', ['TacheController', 'accueil']);
// Flight::route('GET /taches', ['TacheController', 'liste']);
// Flight::route('GET /taches/nouvelle', ['TacheController', 'showCreate']);
// Flight::route('POST /taches', ['TacheController', 'postCreate']);
// Flight::route('GET /taches/corbeille', ['TacheController', 'corbeille']);
// Flight::route('GET /taches/@id', ['TacheController', 'detail']);
// Flight::route('GET /taches/@id/modifier', ['TacheController', 'showEdit']);
// Flight::route('POST /taches/@id/modifier', ['TacheController', 'postEdit']);
// Flight::route('POST /taches/@id/supprimer', ['TacheController', 'postDelete']);
// Flight::route('POST /taches/@id/restaurer', ['TacheController', 'postRestore']);

// // tableau de bord et admin
// Flight::route('GET /dashboard', ['TacheController', 'dashboard']);
// Flight::route('GET /admin', ['TacheController', 'admin']);

// TODO: page 404 avec lien vers l'accueil (Flight::map('notFound', ...))

// Première hello 
Flight::route('GET /', function() {
    Flight::redirect('/index');
});
Flight::route('/index', function() {
    Flight::render('index.php');
});
=======
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ClientController.php';

// avant la route /clients/@id de Mpiaro
Flight::route('GET /clients/nouveau', [new ClientController(), 'nouveau']);
Flight::route('POST /clients', [new ClientController(), 'creer']);
>>>>>>> 2354a6e27e9c77b0b2d87947ffcfd42944cf950c
