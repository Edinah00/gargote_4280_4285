<?php

class ClientLectureRepository
{
    private PDO $pdo;

    public function __construct()
    {
        // ⚠️ Prenez exactement la même méthode que ClientRepository d'Edinah
        // (regardez son constructeur : Flight::db(), un fichier db.php, etc.)
        $this->pdo = Flight::db();
    }

    /** Clients non supprimés logiquement, triés par nom. */
    public function tous(): array
    {
        $sql = 'SELECT id, nom, email, telephone
                FROM client
                WHERE supprime_le IS NULL
                ORDER BY nom';

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}