<?php

class ClientLectureRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        // ⚠️ Prenez exactement la même méthode que ClientRepository d'Edinah
        // (regardez son constructeur : Flight::db(), un fichier db.php, etc.)
        $this->pdo = $pdo ?? Flight::db();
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
    public function compter(array $criteres = []): int
    {
        [$where, $params] = $this->conditions($criteres);
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM client c WHERE ' . implode(' AND ', $where));
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /** Une page de clients, triés par nom. */
    public function page(int $numero, int $parPage, array $criteres = []): array
    {
        [$where, $params] = $this->conditions($criteres);
        $tris = ['nom' => 'c.nom', 'date' => 'c.cree_le'];
        $colonne = $tris[$criteres['tri'] ?? 'nom'] ?? $tris['nom'];
        $ordre = ($criteres['ordre'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';
        $sql = 'SELECT c.id, c.nom, c.email, c.telephone, c.cree_le
                FROM client c
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY ' . $colonne . ' ' . $ordre . ', c.id ' . $ordre . '
                LIMIT :limite OFFSET :decalage';

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limite', $parPage, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', ($numero - 1) * $parPage, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function conditions(array $criteres): array
    {
        $where = ['c.supprime_le IS NULL'];
        $params = [];
        if (($criteres['q'] ?? '') !== '') {
            $where[] = "(c.nom LIKE :nom ESCAPE '\\' OR c.email LIKE :email ESCAPE '\\' OR c.telephone LIKE :telephone ESCAPE '\\')";
            $like = liste_like((string) $criteres['q']);
            $params = [':nom' => $like, ':email' => $like, ':telephone' => $like];
        }
        return [$where, $params];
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
