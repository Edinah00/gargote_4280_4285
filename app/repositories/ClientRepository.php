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
}