<?php
class ClientRepository
{
    public function telephoneExiste(string $tel, ?int $exclureId = null): bool
    {
        $sql = 'SELECT 1 FROM client WHERE telephone = :tel AND supprime_le IS NULL';
        if ($exclureId !== null) {
            $sql .= ' AND id != :id';
        }
        $st = Flight::db()->prepare($sql);
        $params = [':tel' => $tel];
        if ($exclureId !== null) {
            $params[':id'] = $exclureId;
        }
        $st->execute($params);
        return (bool) $st->fetch();
    }

    public function creer(string $nom, ?string $email, ?string $tel): int
    {
        $st = Flight::db()->prepare('INSERT INTO client (nom, email, telephone, cree_le) VALUES (:nom, :email, :tel, :cree_le)');
        $st->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':tel' => $tel,
            ':cree_le' => date('Y-m-d H:i:s'),
        ]);
        return (int) Flight::db()->lastInsertId();
    }
    public function modifier(int $id, string $nom, ?string $email, ?string $tel): void
    {
        $st = Flight::db()->prepare('UPDATE client SET nom = :nom, email = :email, telephone = :tel WHERE id = :id');
        $st->execute([':nom' => $nom, ':email' => $email, ':tel' => $tel, ':id' => $id]);
    }
     public function trouver(int $id): ?array
    {
        $st = Flight::db()->prepare('SELECT * FROM client WHERE id = :id AND supprime_le IS NULL');
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }
 // suppression logique
    public function supprimer(int $id): void
    {
        $st = Flight::db()->prepare('UPDATE client SET supprime_le = CURRENT_TIMESTAMP WHERE id = :id');
        $st->execute([':id' => $id]);
    }
    
}
