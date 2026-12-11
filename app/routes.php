<?php
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/ClientLectureController.php';
require_once __DIR__ . '/erreurs.php';
require_once __DIR__ . '/controllers/CompteController.php';
require_once __DIR__ . '/controllers/ProduitController.php';
require_once __DIR__ . '/controllers/CommandeController.php';
require_once __DIR__ . '/controllers/TableauBordController.php';
require_once __DIR__ . '/controllers/ProfilController.php';
require_once __DIR__ . '/controllers/UtilisateurAdminController.php';
require_once __DIR__ . '/controllers/SecuriteCompteController.php';
require_once __DIR__ . '/controllers/PreferencesController.php';
require_once __DIR__ . '/controllers/JournalController.php';

// Routes de lecture (Mpiaro)
Flight::route('GET /clients', [new ClientLectureController(), 'liste']);
Flight::route('GET /clients/supprimes', [new ClientController(), 'listeSupprimes']);
Flight::route('GET /clients/@id:[0-9]+/supprimer-definitivement', [new ClientController(), 'confirmerSuppressionDefinitive']);
Flight::route('POST /clients/@id:[0-9]+/supprimer-definitivement', [new ClientController(), 'supprimerDefinitivement']);
Flight::route('POST /clients/@id:[0-9]+/restaurer', [new ClientController(), 'restaurer']);
// avant la route /clients/@id de Mpiaro
Flight::route('GET /clients/nouveau', [new ClientController(), 'nouveau']);
Flight::route('POST /clients', [new ClientController(), 'creer']);
Flight::route('GET /clients/@id:[0-9]+', [new ClientLectureController(), 'detail']);
Flight::route('GET /clients/@id:[0-9]+/modifier', [new ClientController(), 'modifier']);
Flight::route('POST /clients/@id:[0-9]+', [new ClientController(), 'mettreAJour']);
Flight::route('GET /clients/@id:[0-9]+/supprimer', [new ClientController(), 'confirmerSuppression']);
Flight::route('POST /clients/@id:[0-9]+/supprimer', [new ClientController(), 'supprimer']);

// Produits : la route /nouveau précède les routes avec identifiant.
Flight::route('GET /produits', [new ProduitController(), 'liste']);
Flight::route('GET /produits/supprimes', [new ProduitController(), 'listeSupprimes']);
Flight::route('GET /produits/nouveau', [new ProduitController(), 'nouveau']);
Flight::route('POST /produits', [new ProduitController(), 'creer']);
Flight::route('GET /produits/@id:[0-9]+/supprimer', [new ProduitController(), 'confirmerSuppression']);
Flight::route('POST /produits/@id:[0-9]+/supprimer', [new ProduitController(), 'supprimer']);
Flight::route('GET /produits/@id:[0-9]+/supprimer-definitivement', [new ProduitController(), 'confirmerSuppressionDefinitive']);
Flight::route('POST /produits/@id:[0-9]+/supprimer-definitivement', [new ProduitController(), 'supprimerDefinitivement']);
Flight::route('POST /produits/@id:[0-9]+/restaurer', [new ProduitController(), 'restaurer']);
Flight::route('GET /produits/@id:[0-9]+/modifier', [new ProduitController(), 'modifier']);
Flight::route('POST /produits/@id:[0-9]+', [new ProduitController(), 'mettreAJour']);
Flight::route('GET /produits/@id:[0-9]+', [new ProduitController(), 'detail']);

// Commandes : les routes nommées précèdent celles qui utilisent un identifiant.
Flight::route('GET /commandes', [new CommandeController(), 'liste']);
Flight::route('GET /commandes/nouveau', [new CommandeController(), 'nouveau']);
Flight::route('POST /commandes', [new CommandeController(), 'creer']);
Flight::route('GET /commandes/@id:[0-9]+/modifier', [new CommandeController(), 'modifier']);
Flight::route('POST /commandes/@id:[0-9]+', [new CommandeController(), 'mettreAJour']);
Flight::route('POST /commandes/@id:[0-9]+/statut', [new CommandeController(), 'changerStatut']);
Flight::route('GET /commandes/@id:[0-9]+', [new CommandeController(), 'detail']);

Flight::route('GET /tableau-de-bord', [new TableauBordController(), 'afficher']);

Flight::route('GET /profil', [new ProfilController(), 'detail']);
Flight::route('GET /profil/modifier', [new ProfilController(), 'modifier']);
Flight::route('POST /profil', [new ProfilController(), 'enregistrer']);

Flight::route('GET /utilisateurs', [new UtilisateurAdminController(), 'liste']);
Flight::route('GET /utilisateurs/@id:[0-9]+/modifier', [new UtilisateurAdminController(), 'modifier']);
Flight::route('POST /utilisateurs/@id:[0-9]+', [new UtilisateurAdminController(), 'enregistrer']);

Flight::route('GET /mot-de-passe-oublie', [new SecuriteCompteController(), 'formulaireOubli']);
Flight::route('POST /mot-de-passe-oublie', [new SecuriteCompteController(), 'demanderReinitialisation']);
Flight::route('GET /reinitialiser/@jeton:[a-f0-9]+', [new SecuriteCompteController(), 'formulaireReinitialisation']);
Flight::route('POST /reinitialiser/@jeton:[a-f0-9]+', [new SecuriteCompteController(), 'reinitialiser']);
Flight::route('GET /email-verification', [new SecuriteCompteController(), 'pageVerification']);
Flight::route('POST /email-verification/renvoyer', [new SecuriteCompteController(), 'renvoyerVerification']);
Flight::route('GET /email-verification/@jeton:[a-f0-9]+', [new SecuriteCompteController(), 'verifierEmail']);
Flight::route('GET /preferences', [new PreferencesController(), 'detail']);
Flight::route('POST /preferences', [new PreferencesController(), 'enregistrer']);
Flight::route('GET /journal', [new JournalController(), 'liste']);
Flight::route('GET /admin/journal', [new JournalController(), 'liste']);

// Inscription, connexion, déconnexion (Mpiaro)
Flight::route('GET /inscription',  [new CompteController(), 'formulaireInscription']);
Flight::route('POST /inscription', [new CompteController(), 'inscrire']);

Flight::route('GET /connexion',  [new CompteController(), 'formulaireConnexion']);
Flight::route('POST /connexion', [new CompteController(), 'connecter']);

Flight::route('POST /deconnexion', [new CompteController(), 'deconnecter']);
