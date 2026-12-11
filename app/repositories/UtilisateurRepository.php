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
}
