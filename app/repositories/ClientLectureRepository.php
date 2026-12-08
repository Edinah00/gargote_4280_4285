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
    /** Un client non supprimé logiquement, ou null s'il n'existe pas. */
    public function trouver(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, nom, email, telephone, cree_le
             FROM client
             WHERE id = :id AND supprime_le IS NULL'
        );
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /** Toutes les commandes d'un client, en UNE seule requête. */
    public function commandesDuClient(int $id): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, commande_le, statut, total
             FROM commande
             WHERE client_id = :id
             ORDER BY commande_le DESC'
        );
        $stmt->execute([':id' => $id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}