<?php
class ClientModel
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

    // ---- lecture / listes (ancien ClientLectureRepository) ----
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
