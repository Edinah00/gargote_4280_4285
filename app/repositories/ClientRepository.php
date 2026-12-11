<?php
class ClientRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Flight::db();
    }

    public function telephoneExiste(string $tel, ?int $exclureId = null): bool
    {
        $sql = 'SELECT 1 FROM client WHERE telephone = :tel AND supprime_le IS NULL';
        if ($exclureId !== null) {
            $sql .= ' AND id != :id';
        }
        $st = $this->pdo->prepare($sql);
        $params = [':tel' => $tel];
        if ($exclureId !== null) {
            $params[':id'] = $exclureId;
        }
        $st->execute($params);
        return (bool) $st->fetch();
    }

    public function creer(string $nom, ?string $email, ?string $tel): int
    {
        $st = $this->pdo->prepare('INSERT INTO client (nom, email, telephone, cree_le) VALUES (:nom, :email, :tel, :cree_le)');
        $st->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':tel' => $tel,
            ':cree_le' => date('Y-m-d H:i:s'),
        ]);
        return (int) $this->pdo->lastInsertId();
    }
    public function modifier(int $id, string $nom, ?string $email, ?string $tel): void
    {
        $st = $this->pdo->prepare('UPDATE client SET nom = :nom, email = :email, telephone = :tel WHERE id = :id AND supprime_le IS NULL');
        $st->execute([':nom' => $nom, ':email' => $email, ':tel' => $tel, ':id' => $id]);
    }
     public function trouver(int $id): ?array
    {
        $st = $this->pdo->prepare('SELECT * FROM client WHERE id = :id AND supprime_le IS NULL');
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }
 // suppression logique
    public function supprimer(int $id): void
    {
        $st = $this->pdo->prepare('UPDATE client SET supprime_le = :supprime_le WHERE id = :id AND supprime_le IS NULL');
        $st->execute([':supprime_le' => date('Y-m-d H:i:s'), ':id' => $id]);
    }

    public function supprimes(): array
    {
        return $this->pdo->query(
            'SELECT c.id, c.nom, c.email, c.telephone, c.cree_le, c.supprime_le,
                    COUNT(co.id) AS commandes_liees
             FROM client c LEFT JOIN commande co ON co.client_id = c.id
             WHERE c.supprime_le IS NOT NULL
             GROUP BY c.id
             ORDER BY c.supprime_le DESC, c.id DESC'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function trouverSupprime(int $id): ?array
    {
        $st = $this->pdo->prepare(
            'SELECT c.id, c.nom, c.email, c.telephone, c.cree_le, c.supprime_le,
                    COUNT(co.id) AS commandes_liees
             FROM client c LEFT JOIN commande co ON co.client_id = c.id
             WHERE c.id = :id AND c.supprime_le IS NOT NULL
             GROUP BY c.id'
        );
        $st->execute([':id' => $id]);
        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function compterCommandesLiees(int $id): int
    {
        $st = $this->pdo->prepare('SELECT COUNT(*) FROM commande WHERE client_id = :id');
        $st->execute([':id' => $id]);
        return (int) $st->fetchColumn();
    }

    public function supprimerDefinitivement(int $id): bool
    {
        $st = $this->pdo->prepare(
            'DELETE FROM client
             WHERE id = :id AND supprime_le IS NOT NULL
               AND NOT EXISTS (SELECT 1 FROM commande WHERE commande.client_id = client.id)'
        );
        $st->execute([':id' => $id]);
        return $st->rowCount() === 1;
    }

    public function restaurer(int $id): bool
    {
        $stmt = $this->pdo->prepare('UPDATE client SET supprime_le = NULL WHERE id = :id AND supprime_le IS NOT NULL');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() === 1;
    }
    
}
