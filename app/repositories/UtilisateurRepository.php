<?php

class UtilisateurRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Flight::db();
    }

    public function emailExiste(string $email): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM utilisateur WHERE email = :email');
        $stmt->execute([':email' => $email]);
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
        $stmt = $this->pdo->prepare(
            'INSERT INTO utilisateur (nom_utilisateur, email, mot_de_passe_hash, role_id, cree_le)
             VALUES (:nom, :email, :hash, :role, :cree_le)'
        );
        $stmt->execute([
            ':nom'   => $nomUtilisateur,
            ':email' => $email,
            ':hash'  => $hash,
            ':role'  => $roleId,
            ':cree_le' => date('Y-m-d H:i:s'),
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /** Utilisateur avec le nom de son rôle, ou null si l'e-mail est inconnu. */
    public function trouverParEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT u.id, u.nom_utilisateur, u.email, u.mot_de_passe_hash,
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
            'SELECT u.id, u.nom_utilisateur, u.email, u.mot_de_passe_hash, r.nom AS role
             FROM utilisateur u JOIN role r ON r.id = u.role_id WHERE u.id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function emailUtiliseParAutre(string $email, int $id): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM utilisateur WHERE email = :email AND id != :id');
        $stmt->execute([':email' => $email, ':id' => $id]);
        return (bool) $stmt->fetchColumn();
    }

    public function mettreAJourProfil(int $id, string $nom, string $email, ?string $hash): void
    {
        if ($hash === null) {
            $stmt = $this->pdo->prepare('UPDATE utilisateur SET nom_utilisateur = :nom, email = :email WHERE id = :id');
            $stmt->execute([':nom' => $nom, ':email' => $email, ':id' => $id]);
            return;
        }

        $stmt = $this->pdo->prepare(
            'UPDATE utilisateur SET nom_utilisateur = :nom, email = :email, mot_de_passe_hash = :hash WHERE id = :id'
        );
        $stmt->execute([':nom' => $nom, ':email' => $email, ':hash' => $hash, ':id' => $id]);
    }

    public function compterComptes(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM utilisateur')->fetchColumn();
    }

    public function listeComptes(int $page, int $parPage): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT u.id, u.nom_utilisateur, u.email, u.cree_le, r.nom AS role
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
            'SELECT u.id, u.nom_utilisateur, u.email, u.role_id, r.nom AS role
             FROM utilisateur u JOIN role r ON r.id = u.role_id WHERE u.id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function mettreAJourCompteAdmin(int $id, string $nom, string $email, int $roleId): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE utilisateur SET nom_utilisateur = :nom, email = :email, role_id = :role_id WHERE id = :id'
        );
        $stmt->execute([':nom' => $nom, ':email' => $email, ':role_id' => $roleId, ':id' => $id]);
    }

    public function nombreAdministrateurs(): int
    {
        return (int) $this->pdo->query(
            "SELECT COUNT(*) FROM utilisateur u JOIN role r ON r.id = u.role_id WHERE lower(r.nom) = 'administrateur'"
        )->fetchColumn();
    }
}
