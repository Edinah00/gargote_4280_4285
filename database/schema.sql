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
    cree_le           TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    email_verifie_le  TEXT,
    email_en_attente  TEXT
);

CREATE TABLE jeton_reinitialisation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(id) ON DELETE CASCADE,
    jeton_hash TEXT NOT NULL UNIQUE,
    expire_le TEXT NOT NULL,
    utilise_le TEXT,
    demande_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE jeton_verification_email (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(id) ON DELETE CASCADE,
    email TEXT NOT NULL,
    jeton_hash TEXT NOT NULL UNIQUE,
    expire_le TEXT NOT NULL,
    utilise_le TEXT,
    demande_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE audit_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER REFERENCES utilisateur(id) ON DELETE SET NULL,
    action TEXT NOT NULL,
    cible_type TEXT,
    cible_id INTEGER,
    details TEXT,
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE commande_historique (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id INTEGER NOT NULL REFERENCES commande(id) ON DELETE CASCADE,
    ancien_statut TEXT NOT NULL,
    nouveau_statut TEXT NOT NULL,
    utilisateur_id INTEGER REFERENCES utilisateur(id) ON DELETE SET NULL,
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE preference_utilisateur (
    utilisateur_id INTEGER PRIMARY KEY REFERENCES utilisateur(id) ON DELETE CASCADE,
    langue TEXT NOT NULL DEFAULT 'fr' CHECK (langue IN ('fr', 'mg')),
    notifications INTEGER NOT NULL DEFAULT 1 CHECK (notifications IN (0, 1)),
    modifie_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE parametre_application (
    cle TEXT PRIMARY KEY,
    valeur TEXT NOT NULL
);
INSERT INTO parametre_application (cle, valeur) VALUES ('seuil_stock_bas', '5');

CREATE TABLE requete_idempotente (
    jeton_hash TEXT PRIMARY KEY,
    utilisateur_id INTEGER REFERENCES utilisateur(id) ON DELETE SET NULL,
    operation TEXT NOT NULL,
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE limite_reinitialisation (
    empreinte_email TEXT PRIMARY KEY,
    nombre INTEGER NOT NULL CHECK (nombre > 0),
    fenetre_debut TEXT NOT NULL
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
CREATE INDEX idx_audit_date ON audit_log(cree_le DESC);
CREATE INDEX idx_audit_action ON audit_log(action);
CREATE INDEX idx_historique_commande ON commande_historique(commande_id, cree_le);
CREATE INDEX idx_jeton_reset_utilisateur ON jeton_reinitialisation(utilisateur_id, demande_le);
CREATE INDEX idx_jeton_verification_utilisateur ON jeton_verification_email(utilisateur_id, demande_le);

