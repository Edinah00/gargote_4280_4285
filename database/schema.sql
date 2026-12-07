-- utilisateurs
CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT NOT NULL,
  prenom TEXT NOT NULL,
  email TEXT NOT NULL UNIQUE,
  password_hash TEXT NOT NULL,
  telephone TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT 'utilisateur',
  created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

-- tâches
CREATE TABLE IF NOT EXISTS taches (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL REFERENCES users(id),
  titre TEXT NOT NULL,
  description TEXT,
  statut TEXT NOT NULL DEFAULT 'a_faire',
  date_limite TEXT,
  supprime_le TEXT,
  created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

-- TODO: table historique_statut (tache_id, ancien, nouveau, date) pour la page détail
-- TODO: table reset_token (user_id, token, expire_le) pour mot de passe oublié
-- TODO: index sur taches(user_id, statut)
