<?php
class MigrationNiveau3
{
    public static function appliquer(PDO $pdo): void
    {
        $colonnes = array_column($pdo->query('PRAGMA table_info(utilisateur)')->fetchAll(PDO::FETCH_ASSOC), 'name');
        if (!$colonnes) throw new RuntimeException('La base doit être créée avec schema.sql avant la migration.');
        $ancienneBaseSansVerification = !in_array('email_verifie_le', $colonnes, true);
        if ($ancienneBaseSansVerification) $pdo->exec('ALTER TABLE utilisateur ADD COLUMN email_verifie_le TEXT');
        if (!in_array('email_en_attente', $colonnes, true)) $pdo->exec('ALTER TABLE utilisateur ADD COLUMN email_en_attente TEXT');
        $pdo->exec('CREATE TABLE IF NOT EXISTS schema_migration (nom TEXT PRIMARY KEY, applique_le TEXT NOT NULL)');
        $dejaAppliquee = $pdo->query("SELECT 1 FROM schema_migration WHERE nom = 'niveau3_partie1' LIMIT 1")->fetchColumn();
        if (!$dejaAppliquee && $ancienneBaseSansVerification) {
            $pdo->exec('UPDATE utilisateur SET email_verifie_le = cree_le WHERE email_verifie_le IS NULL');
        }
        if (!$dejaAppliquee) {
            $stmt = $pdo->prepare('INSERT INTO schema_migration (nom, applique_le) VALUES (:nom, :date)');
            $stmt->execute([':nom' => 'niveau3_partie1', ':date' => date('Y-m-d H:i:s')]);
        }
        $pdo->exec("CREATE TABLE IF NOT EXISTS jeton_reinitialisation (id INTEGER PRIMARY KEY AUTOINCREMENT, utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(id) ON DELETE CASCADE, jeton_hash TEXT NOT NULL UNIQUE, expire_le TEXT NOT NULL, utilise_le TEXT, demande_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS jeton_verification_email (id INTEGER PRIMARY KEY AUTOINCREMENT, utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(id) ON DELETE CASCADE, email TEXT NOT NULL, jeton_hash TEXT NOT NULL UNIQUE, expire_le TEXT NOT NULL, utilise_le TEXT, demande_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS audit_log (id INTEGER PRIMARY KEY AUTOINCREMENT, utilisateur_id INTEGER REFERENCES utilisateur(id) ON DELETE SET NULL, action TEXT NOT NULL, cible_type TEXT, cible_id INTEGER, details TEXT, cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS commande_historique (id INTEGER PRIMARY KEY AUTOINCREMENT, commande_id INTEGER NOT NULL REFERENCES commande(id) ON DELETE CASCADE, ancien_statut TEXT NOT NULL, nouveau_statut TEXT NOT NULL, utilisateur_id INTEGER REFERENCES utilisateur(id) ON DELETE SET NULL, cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS preference_utilisateur (utilisateur_id INTEGER PRIMARY KEY REFERENCES utilisateur(id) ON DELETE CASCADE, langue TEXT NOT NULL DEFAULT 'fr' CHECK(langue IN ('fr','mg')), notifications INTEGER NOT NULL DEFAULT 1 CHECK(notifications IN (0,1)), modifie_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS parametre_application (cle TEXT PRIMARY KEY, valeur TEXT NOT NULL)");
        $pdo->exec("INSERT OR IGNORE INTO parametre_application (cle, valeur) VALUES ('seuil_stock_bas', '5')");
        $pdo->exec("CREATE TABLE IF NOT EXISTS requete_idempotente (jeton_hash TEXT PRIMARY KEY, utilisateur_id INTEGER REFERENCES utilisateur(id) ON DELETE SET NULL, operation TEXT NOT NULL, cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)");
        $pdo->exec('CREATE TABLE IF NOT EXISTS limite_reinitialisation (empreinte_email TEXT PRIMARY KEY, nombre INTEGER NOT NULL CHECK(nombre > 0), fenetre_debut TEXT NOT NULL)');
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_audit_date ON audit_log(cree_le DESC)');
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_audit_action ON audit_log(action)');
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_historique_commande ON commande_historique(commande_id, cree_le)');
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_jeton_reset_utilisateur ON jeton_reinitialisation(utilisateur_id, demande_le)');
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_jeton_verification_utilisateur ON jeton_verification_email(utilisateur_id, demande_le)');
        $pdo->exec("INSERT OR IGNORE INTO preference_utilisateur (utilisateur_id, langue, notifications) SELECT id, 'fr', 1 FROM utilisateur");
    }
}
