<?php
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/ClientLectureController.php';
require_once __DIR__ . '/erreurs.php';
require_once __DIR__ . '/controllers/CompteController.php';

// Routes de lecture (Mpiaro)
Flight::route('GET /clients', [new ClientLectureController(), 'liste']);
// avant la route /clients/@id de Mpiaro
Flight::route('GET /clients/nouveau', [new ClientController(), 'nouveau']);
Flight::route('POST /clients', [new ClientController(), 'creer']);
Flight::route('GET /clients/@id:[0-9]+', [new ClientLectureController(), 'detail']);
Flight::route('GET /clients/@id:[0-9]+/modifier', [new ClientController(), 'modifier']);
Flight::route('POST /clients/@id:[0-9]+', [new ClientController(), 'mettreAJour']);
Flight::route('GET /clients/@id:[0-9]+/supprimer', [new ClientController(), 'confirmerSuppression']);
Flight::route('POST /clients/@id:[0-9]+/supprimer', [new ClientController(), 'supprimer']);

// Inscription, connexion, déconnexion (Mpiaro)
Flight::route('GET /inscription',  [new CompteController(), 'formulaireInscription']);
Flight::route('POST /inscription', [new CompteController(), 'inscrire']);

Flight::route('GET /connexion',  [new CompteController(), 'formulaireConnexion']);
Flight::route('POST /connexion', [new CompteController(), 'connecter']);

Flight::route('POST /deconnexion', [new CompteController(), 'deconnecter']);