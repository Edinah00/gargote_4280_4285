<?php
require_once __DIR__ . '/JournalModel.php';

class ConflitEmailException extends RuntimeException {}

class UtilisateurModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Flight::db();
    }

    public function emailExiste(string $email): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM utilisateur WHERE email = :email OR email_en_attente = :email_en_attente');
        $stmt->execute([':email' => $email, ':email_en_attente' => $email]);
        return (bool) $stmt->fetchColumn();
    }

    /** Identifiant d'un rôle d'après son nom, ou null s'il n'existe pas. */
    public function idRole(string $nom): ?int
    {
        $stmt = $this->pdo->prepare('SELECT id FROM role WHERE nom = :nom');
        $stmt->execute([':nom' => $nom]);
        $id = $stmt->fetchColumn();
        return $id === false ? null : (int) $id;
    }

    public function creer(string $nomUtilisateur, string $email, string $hash, int $roleId): int
    {
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO utilisateur (nom_utilisateur, email, mot_de_passe_hash, role_id, cree_le)
                 VALUES (:nom, :email, :hash, :role, :cree_le)'
            );
            $stmt->execute([
                ':nom' => $nomUtilisateur, ':email' => $email, ':hash' => $hash,
                ':role' => $roleId, ':cree_le' => date('Y-m-d H:i:s'),
            ]);
        } catch (PDOException $e) {
            if (stripos($e->getMessage(), 'unique') !== false || stripos($e->getMessage(), 'constraint') !== false) throw new ConflitEmailException('Adresse e-mail déjà utilisée.', 0, $e);
            throw $e;
        }
        return (int) $this->pdo->lastInsertId();
    }

    /** Utilisateur avec le nom de son rôle, ou null si l'e-mail est inconnu. */
    public function trouverParEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT u.id, u.nom_utilisateur, u.email, u.email_verifie_le, u.email_en_attente, u.mot_de_passe_hash,
                    r.nom AS role
             FROM utilisateur u
             JOIN role r ON r.id = u.role_id
             WHERE u.email = :email'
        );
        $stmt->execute([':email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function trouverProfil(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT u.id, u.nom_utilisateur, u.email, u.email_verifie_le, u.email_en_attente, u.mot_de_passe_hash, r.nom AS role
             FROM utilisateur u JOIN role r ON r.id = u.role_id WHERE u.id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function emailUtiliseParAutre(string $email, int $id): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM utilisateur WHERE (email = :email OR email_en_attente = :email_en_attente) AND id != :id');
        $stmt->execute([':email' => $email, ':email_en_attente' => $email, ':id' => $id]);
        return (bool) $stmt->fetchColumn();
    }

    public function mettreAJourProfil(int $id, string $nom, string $email, ?string $hash): void
    {
        try {
            if ($hash === null) {
                $stmt = $this->pdo->prepare('UPDATE utilisateur SET nom_utilisateur = :nom, email = :email WHERE id = :id');
                $stmt->execute([':nom' => $nom, ':email' => $email, ':id' => $id]);
                return;
            }
            $stmt = $this->pdo->prepare('UPDATE utilisateur SET nom_utilisateur = :nom, email = :email, mot_de_passe_hash = :hash WHERE id = :id');
            $stmt->execute([':nom' => $nom, ':email' => $email, ':hash' => $hash, ':id' => $id]);
        } catch (PDOException $e) {
            if (stripos($e->getMessage(), 'unique') !== false || stripos($e->getMessage(), 'constraint') !== false) throw new ConflitEmailException('Adresse e-mail déjà utilisée.', 0, $e);
            throw $e;
        }
    }

    public function compterComptes(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM utilisateur')->fetchColumn();
    }

    public function listeComptes(int $page, int $parPage): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT u.id, u.nom_utilisateur, u.email, u.email_verifie_le, u.email_en_attente, u.cree_le, r.nom AS role
             FROM utilisateur u JOIN role r ON r.id = u.role_id
             ORDER BY u.nom_utilisateur COLLATE NOCASE, u.id
             LIMIT :limite OFFSET :decalage'
        );
        $stmt->bindValue(':limite', $parPage, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', ($page - 1) * $parPage, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listeRoles(): array
    {
        return $this->pdo->query('SELECT id, nom FROM role ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function trouverCompte(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT u.id, u.nom_utilisateur, u.email, u.email_en_attente, u.email_verifie_le, u.role_id, r.nom AS role
             FROM utilisateur u JOIN role r ON r.id = u.role_id WHERE u.id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function mettreAJourCompteAdmin(int $id, string $nom, string $email, int $roleId, string $emailActuel): void
    {
        try {
            $stmt = $this->pdo->prepare(
            'UPDATE utilisateur SET nom_utilisateur = :nom,
                email_en_attente = CASE WHEN email <> :email_actuel THEN :email ELSE email_en_attente END,
                role_id = :role_id WHERE id = :id'
            );
            $stmt->execute([':nom' => $nom, ':email_actuel' => $emailActuel, ':email' => $email, ':role_id' => $roleId, ':id' => $id]);
        } catch (PDOException $e) {
            if (stripos($e->getMessage(), 'unique') !== false || stripos($e->getMessage(), 'constraint') !== false) throw new ConflitEmailException('Adresse e-mail déjà utilisée.', 0, $e);
            throw $e;
        }
    }

    public function enregistrerJeton(string $table, int $utilisateurId, string $jetonHash, string $expireLe, ?string $email = null): void
    {
        if (!in_array($table, ['jeton_reinitialisation', 'jeton_verification_email'], true)) {
            throw new InvalidArgumentException('Type de jeton invalide.');
        }
        $this->pdo->prepare("UPDATE {$table} SET utilise_le = :maintenant WHERE utilisateur_id = :id AND utilise_le IS NULL")
            ->execute([':maintenant' => date('Y-m-d H:i:s'), ':id' => $utilisateurId]);
        if ($table === 'jeton_verification_email') {
            $stmt = $this->pdo->prepare("INSERT INTO {$table} (utilisateur_id, email, jeton_hash, expire_le, demande_le) VALUES (:id, :email, :hash, :expire, :demande)");
            $stmt->execute([':id' => $utilisateurId, ':email' => $email, ':hash' => $jetonHash, ':expire' => $expireLe, ':demande' => date('Y-m-d H:i:s')]);
            return;
        }
        $stmt = $this->pdo->prepare("INSERT INTO {$table} (utilisateur_id, jeton_hash, expire_le, demande_le) VALUES (:id, :hash, :expire, :demande)");
        $stmt->execute([':id' => $utilisateurId, ':hash' => $jetonHash, ':expire' => $expireLe, ':demande' => date('Y-m-d H:i:s')]);
    }

    public function demandesRecentes(int $utilisateurId, string $table, int $minutes = 60): int
    {
        if (!in_array($table, ['jeton_reinitialisation', 'jeton_verification_email'], true)) {
            throw new InvalidArgumentException('Type de jeton invalide.');
        }
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$table} WHERE utilisateur_id = :id AND demande_le >= :limite");
        $stmt->execute([':id' => $utilisateurId, ':limite' => date('Y-m-d H:i:s', time() - $minutes * 60)]);
        return (int) $stmt->fetchColumn();
    }

    public function autoriserReinitialisation(string $email): bool
    {
        $maintenant = date('Y-m-d H:i:s');
        $limite = date('Y-m-d H:i:s', time() - 3600);
        $this->pdo->prepare('DELETE FROM limite_reinitialisation WHERE fenetre_debut < :limite_ancienne')->execute([':limite_ancienne' => date('Y-m-d H:i:s', time() - 30 * 86400)]);
        $stmt = $this->pdo->prepare("INSERT INTO limite_reinitialisation (empreinte_email, nombre, fenetre_debut)
            VALUES (:hash, 1, :maintenant)
            ON CONFLICT(empreinte_email) DO UPDATE SET
                nombre = CASE WHEN fenetre_debut <= :limite_reset THEN 1 ELSE nombre + 1 END,
                fenetre_debut = CASE WHEN fenetre_debut <= :limite_fenetre THEN :date_reset ELSE fenetre_debut END");
        $hash = hash('sha256', mb_strtolower(trim($email)));
        $stmt->execute([':hash' => $hash, ':maintenant' => $maintenant, ':limite_reset' => $limite, ':limite_fenetre' => $limite, ':date_reset' => $maintenant]);
        $stmt = $this->pdo->prepare('SELECT nombre FROM limite_reinitialisation WHERE empreinte_email = :hash');
        $stmt->execute([':hash' => $hash]);
        return (int) $stmt->fetchColumn() <= 3;
    }

    public function trouverJeton(string $table, string $hash): ?array
    {
        if (!in_array($table, ['jeton_reinitialisation', 'jeton_verification_email'], true)) {
            throw new InvalidArgumentException('Type de jeton invalide.');
        }
        $stmt = $this->pdo->prepare("SELECT * FROM {$table} WHERE jeton_hash = :hash AND utilise_le IS NULL AND expire_le > :maintenant");
        $stmt->execute([':hash' => $hash, ':maintenant' => date('Y-m-d H:i:s')]);
        return $stmt->fetch() ?: null;
    }

    public function marquerJetonUtilise(string $table, int $id): void
    {
        if (!in_array($table, ['jeton_reinitialisation', 'jeton_verification_email'], true)) {
            throw new InvalidArgumentException('Type de jeton invalide.');
        }
        $stmt = $this->pdo->prepare("UPDATE {$table} SET utilise_le = :maintenant WHERE id = :id AND utilise_le IS NULL");
        $stmt->execute([':maintenant' => date('Y-m-d H:i:s'), ':id' => $id]);
    }

    /** Consomme un jeton de réinitialisation et met à jour le mot de passe atomiquement. */
    public function reinitialiserMotDePasse(string $jetonHash, string $hashMotDePasse): bool
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare('SELECT id, utilisateur_id FROM jeton_reinitialisation WHERE jeton_hash = :hash AND utilise_le IS NULL AND expire_le > :maintenant');
            $stmt->execute([':hash' => $jetonHash, ':maintenant' => date('Y-m-d H:i:s')]);
            $jeton = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$jeton) {
                $this->pdo->rollBack();
                return false;
            }

            $date = date('Y-m-d H:i:s');
            $stmt = $this->pdo->prepare('UPDATE jeton_reinitialisation SET utilise_le = :date WHERE id = :id AND utilise_le IS NULL AND expire_le > :date_limite');
            $stmt->execute([':date' => $date, ':date_limite' => $date, ':id' => $jeton['id']]);
            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }

            $this->mettreAJourMotDePasse((int) $jeton['utilisateur_id'], $hashMotDePasse);
            JournalModel::enregistrer('mot_de_passe_reinitialise', 'utilisateur', (int) $jeton['utilisateur_id'], [], (int) $jeton['utilisateur_id']);
            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    /** @return 'ok'|'invalide'|'email_occupe' */
    public function verifierEmailAvecJeton(string $jetonHash): string
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare('SELECT id, utilisateur_id, email FROM jeton_verification_email WHERE jeton_hash = :hash AND utilise_le IS NULL AND expire_le > :maintenant');
            $stmt->execute([':hash' => $jetonHash, ':maintenant' => date('Y-m-d H:i:s')]);
            $jeton = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$jeton) {
                $this->pdo->rollBack();
                return 'invalide';
            }

            $date = date('Y-m-d H:i:s');
            $stmt = $this->pdo->prepare('UPDATE jeton_verification_email SET utilise_le = :date WHERE id = :id AND utilise_le IS NULL AND expire_le > :date_limite');
            $stmt->execute([':date' => $date, ':date_limite' => $date, ':id' => $jeton['id']]);
            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return 'invalide';
            }

            $stmt = $this->pdo->prepare('UPDATE utilisateur SET email = :email, email_verifie_le = :date, email_en_attente = NULL WHERE id = :id');
            $stmt->execute([':email' => $jeton['email'], ':date' => $date, ':id' => $jeton['utilisateur_id']]);
            JournalModel::enregistrer('email_verifie', 'utilisateur', (int) $jeton['utilisateur_id'], [], (int) $jeton['utilisateur_id']);
            $this->pdo->commit();
            return 'ok';
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            if (stripos($e->getMessage(), 'unique') !== false || stripos($e->getMessage(), 'constraint') !== false) return 'email_occupe';
            throw $e;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    public function mettreAJourMotDePasse(int $id, string $hash): void
    {
        $this->pdo->prepare('UPDATE utilisateur SET mot_de_passe_hash = :hash WHERE id = :id')->execute([':hash' => $hash, ':id' => $id]);
    }

    public function verifierAdresse(int $id, string $email): void
    {
        $this->pdo->prepare('UPDATE utilisateur SET email = :email, email_verifie_le = :maintenant, email_en_attente = NULL WHERE id = :id')
            ->execute([':email' => $email, ':maintenant' => date('Y-m-d H:i:s'), ':id' => $id]);
    }

    public function demanderChangementEmail(int $id, string $email): void
    {
        $this->pdo->prepare('UPDATE utilisateur SET email_en_attente = :email WHERE id = :id')->execute([':email' => $email, ':id' => $id]);
    }

    public function preference(int $id): array
    {
        $stmt = $this->pdo->prepare('SELECT langue, notifications FROM preference_utilisateur WHERE utilisateur_id = :id');
        $stmt->execute([':id' => $id]);
        $resultat = $stmt->fetch();
        return $resultat ?: ['langue' => 'fr', 'notifications' => 1];
    }

    public function enregistrerPreference(int $id, string $langue, int $notifications): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO preference_utilisateur (utilisateur_id, langue, notifications, modifie_le) VALUES (:id, :langue, :notifications, :date)
             ON CONFLICT(utilisateur_id) DO UPDATE SET langue = excluded.langue, notifications = excluded.notifications, modifie_le = excluded.modifie_le'
        );
        $stmt->execute([':id' => $id, ':langue' => $langue, ':notifications' => $notifications, ':date' => date('Y-m-d H:i:s')]);
    }

    public function nombreAdministrateurs(): int
    {
        return (int) $this->pdo->query(
            "SELECT COUNT(*) FROM utilisateur u JOIN role r ON r.id = u.role_id WHERE lower(r.nom) = 'administrateur'"
        )->fetchColumn();
    }

    // ---- e-mail de démonstration (ancien EmailSimule) ----

    public static function envoyerEmail(string $destinataire, string $sujet, string $lien): void
    {
        if (isset($lien[0]) && $lien[0] === '/') {
            $base = rtrim((string) (getenv('GARGOTE_BASE_URL') ?: 'http://localhost:8001'), '/');
            $lien = $base . $lien;
        }
        $dossier = dirname(__DIR__, 2) . '/var/outbox';
        if (!is_dir($dossier) && !mkdir($dossier, 0700, true) && !is_dir($dossier)) {
            throw new RuntimeException('La boîte e-mail de démonstration est inaccessible.');
        }
        $nom = date('Ymd-His') . '-' . bin2hex(random_bytes(5)) . '.txt';
        $contenu = "À : {$destinataire}\nObjet : {$sujet}\nLien : {$lien}\n\n";
        if (file_put_contents($dossier . '/' . $nom, $contenu, LOCK_EX) === false) {
            throw new RuntimeException('Impossible de préparer l’e-mail de démonstration.');
        }
    }
}
