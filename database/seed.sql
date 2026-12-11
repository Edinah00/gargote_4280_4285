-- seed.sql : données de démonstration (gargote)
-- Mots de passe de démonstration (hachés bcrypt, jamais en clair dans la base) :
--   admin@gargote.mg  -> Admin123!
--   gest@gargote.mg   -> Gest123!
--   rivo@gargote.mg   -> User123!
--   soa@gargote.mg    -> User123!
-- À utiliser uniquement en développement.

PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

-- Rôles (le Visiteur n'a pas de compte, donc pas de ligne)
INSERT INTO role (id, nom) VALUES
  (1, 'Utilisateur'),
  (2, 'Gestionnaire'),
  (3, 'Administrateur');

-- Utilisateurs
INSERT INTO utilisateur (id, nom_utilisateur, email, mot_de_passe_hash, role_id, email_verifie_le) VALUES
  (1, 'Admin',    'admin@gargote.mg', '$2y$10$UEbABAHjPeOV10KGOpreh.QU3BjOPgrJTzu9MWGxH2m4T9tmt71bO', 3, CURRENT_TIMESTAMP),
  (2, 'Gestion',  'gest@gargote.mg',  '$2y$10$OvNRdH77t4J1Hjg1VNtthubaCZJKhan3.eIhQbm9AYeRswbHfAARW', 2, CURRENT_TIMESTAMP),
  (3, 'Rivo',     'rivo@gargote.mg',  '$2y$10$jZc3fwHfBpmv4/4kgsnUi.f4Hukg7ve8Yo7HjF.Q2S/9JySTmG2Z6', 1, CURRENT_TIMESTAMP),
  (4, 'Soa',      'soa@gargote.mg',   '$2y$10$jZc3fwHfBpmv4/4kgsnUi.f4Hukg7ve8Yo7HjF.Q2S/9JySTmG2Z6', 1, CURRENT_TIMESTAMP);
-- Admin123!
-- Gest123!
-- User123!

INSERT INTO preference_utilisateur (utilisateur_id, langue, notifications)
SELECT id, 'fr', 1 FROM utilisateur;
-- User123!

-- Catégories
INSERT INTO categorie (id, nom) VALUES
  (1, 'Plats'),
  (2, 'Snacks'),
  (3, 'Boissons'),
  (4, 'Desserts');

-- Produits (prix en Ariary ; le dernier est supprimé logiquement)
INSERT INTO produit (id, nom, prix, stock, categorie_id, disponible, supprime_le) VALUES
  (1, 'Romazava', 6000, 18, 1, 1, NULL),
  (2, 'Ravitoto sy henakisoa', 7000, 12, 1, 1, NULL),
  (3, 'Vary sy laoka (poulet)', 5500, 20, 1, 1, NULL),
  (4, 'Kitoza grillé', 8000, 8, 1, 1, NULL),
  (5, 'Akoho sy voanio', 9000, 0, 1, 0, NULL),
  (6, 'Mofo gasy', 300, 40, 2, 1, NULL),
  (7, 'Mofo anana', 500, 30, 2, 1, NULL),
  (8, 'Sambos', 400, 25, 2, 1, NULL),
  (9, 'Ranonapango', 500, 35, 3, 1, NULL),
  (10, 'Jus de citron', 1500, 16, 3, 1, NULL),
  (11, 'Eau minérale 1,5 L', 2000, 24, 3, 1, NULL),
  (12, 'Coca-Cola 33 cl', 2500, 18, 3, 1, NULL),
  (13, 'Café noir', 800, 50, 3, 1, NULL),
  (14, 'Koba', 500, 20, 4, 1, NULL),
  (15, 'Salade de fruits', 2000, 10, 4, 1, NULL),
  (16, 'Ancien plat du jour', 4000, 0, 1, 0, '2026-11-20 10:00:00');

-- Clients (le dernier est supprimé logiquement)
INSERT INTO client (id, nom, email, telephone, cree_le, supprime_le) VALUES
  (1, 'Rakoto Jean',        'rakoto.jean@example.mg', '0340000001', '2026-11-02 09:00:00', NULL),
  (2, 'Rasoa Hanitra',      'rasoa.h@example.mg',     '0340000002', '2026-11-05 10:30:00', NULL),
  (3, 'Andry Rabe',         NULL,                     '0340000003', '2026-11-10 08:15:00', NULL),
  (4, 'Mialy Razafy',       'mialy.r@example.mg',     '0340000004', '2026-11-12 14:00:00', NULL),
  (5, 'Tsiory Randria',     NULL,                     '0340000005', '2026-11-18 11:45:00', NULL),
  (6, 'Lalaina Rakotomalala','lalaina@example.mg',    '0340000006', '2026-11-25 16:20:00', NULL),
  (7, 'Ancien Client',      NULL,                     '0340000007', '2026-10-01 09:00:00', '2026-11-28 15:00:00');

-- Commandes (total = somme quantité x prix unitaire des lignes)
INSERT INTO commande (id, client_id, utilisateur_id, commande_le, statut, total) VALUES
  (1, 1, 3, '2026-12-01 12:10:00', 'payee', 14000),
  (2, 2, 3, '2026-12-01 12:45:00', 'payee', 6600),
  (3, 3, 4, '2026-12-02 19:05:00', 'payee', 9500),
  (4, 4, 3, '2026-12-03 11:50:00', 'payee', 20500),
  (5, 1, 4, '2026-12-04 13:00:00', 'payee', 15500),
  (6, 5, 3, '2026-12-05 12:20:00', 'servie', 3600),
  (7, 2, 4, '2026-12-06 18:30:00', 'annulee', 9000),
  (8, 6, 3, '2026-12-07 12:00:00', 'en_cours', 26000),
  (9, 3, 3, '2026-12-07 12:30:00', 'en_cours', 7400);

-- Lignes de commande (prix_unitaire = prix du produit au moment de la commande)
INSERT INTO ligne_commande (id, commande_id, produit_id, quantite, prix_unitaire) VALUES
  (1, 1, 1, 2, 6000),
  (2, 1, 11, 1, 2000),
  (3, 2, 3, 1, 5500),
  (4, 2, 9, 1, 500),
  (5, 2, 6, 2, 300),
  (6, 3, 2, 1, 7000),
  (7, 3, 12, 1, 2500),
  (8, 4, 4, 2, 8000),
  (9, 4, 10, 2, 1500),
  (10, 4, 14, 3, 500),
  (11, 5, 1, 1, 6000),
  (12, 5, 3, 1, 5500),
  (13, 5, 11, 2, 2000),
  (14, 6, 7, 4, 500),
  (15, 6, 13, 2, 800),
  (16, 7, 5, 1, 9000),
  (17, 8, 1, 3, 6000),
  (18, 8, 11, 3, 2000),
  (19, 8, 15, 1, 2000),
  (20, 9, 8, 6, 400),
  (21, 9, 12, 2, 2500);

COMMIT;
