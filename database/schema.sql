-- gargote (SQLite)
PRAGMA foreign_keys = ON;

CREATE TABLE role (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE utilisateur (
    id                INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_utilisateur   TEXT NOT NULL,
    email             TEXT NOT NULL UNIQUE,
    mot_de_passe_hash TEXT NOT NULL, -- bcrypt
    role_id           INTEGER NOT NULL REFERENCES role(id) ON DELETE RESTRICT,
    cree_le           TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorie (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE client (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    nom         TEXT NOT NULL,
    email       TEXT,
    telephone   TEXT UNIQUE,
    cree_le     TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    supprime_le TEXT -- suppression logique
);

CREATE TABLE produit (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    nom          TEXT NOT NULL,
    prix         INTEGER NOT NULL CHECK (prix >= 0), -- Ariary
    stock        INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
    categorie_id INTEGER NOT NULL REFERENCES categorie(id) ON DELETE RESTRICT,
    disponible   INTEGER NOT NULL DEFAULT 1 CHECK (disponible IN (0, 1)),
    supprime_le  TEXT -- suppression logique
);

CREATE TABLE commande (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id      INTEGER NOT NULL REFERENCES client(id) ON DELETE RESTRICT,
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(id) ON DELETE RESTRICT,
    commande_le    TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut         TEXT NOT NULL DEFAULT 'en_cours'
                   CHECK (statut IN ('en_cours', 'servie', 'payee', 'annulee')),
    total          INTEGER NOT NULL DEFAULT 0 CHECK (total >= 0)
);

CREATE TABLE ligne_commande (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id   INTEGER NOT NULL REFERENCES commande(id) ON DELETE CASCADE,
    produit_id    INTEGER NOT NULL REFERENCES produit(id) ON DELETE RESTRICT,
    quantite      INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire INTEGER NOT NULL CHECK (prix_unitaire >= 0), -- prix au moment de la commande
    UNIQUE (commande_id, produit_id)
);

-- index
CREATE INDEX idx_client_nom       ON client(nom);
CREATE INDEX idx_produit_categorie ON produit(categorie_id);
CREATE INDEX idx_commande_client  ON commande(client_id);
CREATE INDEX idx_commande_statut  ON commande(statut);
CREATE INDEX idx_commande_commande_le ON commande(commande_le);
CREATE INDEX idx_commande_utilisateur_id ON commande(utilisateur_id);
CREATE INDEX idx_ligne_commande   ON ligne_commande(commande_id);

