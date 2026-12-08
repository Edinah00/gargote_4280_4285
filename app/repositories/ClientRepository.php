<?php
class ClientRepository
{
    public function telephoneExiste(string $tel): bool
    {
        $st = Flight::db()->prepare('SELECT 1 FROM client WHERE telephone = :tel AND supprime_le IS NULL');
        $st->execute([':tel' => $tel]);
        return (bool) $st->fetch();
    }

    public function creer(string $nom, ?string $email, ?string $tel): int
    {
        $st = Flight::db()->prepare('INSERT INTO client (nom, email, telephone) VALUES (:nom, :email, :tel)');
        $st->execute([':nom' => $nom, ':email' => $email, ':tel' => $tel]);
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