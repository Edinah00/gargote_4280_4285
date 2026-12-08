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

    /** Nombre de clients non supprimés logiquement. */
    public function compter(): int
    {
        $sql = 'SELECT COUNT(*) FROM client WHERE supprime_le IS NULL';
        return (int) $this->pdo->query($sql)->fetchColumn();
    }

    /** Une page de clients, triés par nom. */
    public function page(int $numero, int $parPage): array
    {
        $sql = 'SELECT id, nom, email, telephone
                FROM client
                WHERE supprime_le IS NULL
                ORDER BY nom
                LIMIT :limite OFFSET :decalage';

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limite', $parPage, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', ($numero - 1) * $parPage, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}