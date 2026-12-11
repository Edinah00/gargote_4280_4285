<?php
require_once __DIR__ . '/CategorieRepository.php';

class ProduitRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Flight::db();
    }

    public function compter(array $criteres = []): int
    {
        [$conditions, $parametres] = $this->conditions($criteres);
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM produit p WHERE ' . implode(' AND ', $conditions));
        $stmt->execute($parametres);
        return (int) $stmt->fetchColumn();
    }

    public function liste(int $page, int $parPage = 10, array $criteres = []): array
    {
        [$conditions, $parametres] = $this->conditions($criteres);
        $tris = ['nom' => 'p.nom', 'prix' => 'p.prix', 'stock' => 'p.stock', 'categorie' => 'c.nom'];
        $tri = $criteres['tri'] ?? 'nom';
        $colonne = $tris[$tri] ?? $tris['nom'];
        $ordre = ($criteres['ordre'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';
        $stmt = $this->pdo->prepare(
            'SELECT p.id, p.nom, p.prix, p.stock, p.categorie_id, p.disponible, c.nom AS categorie
             FROM produit p
             INNER JOIN categorie c ON c.id = p.categorie_id
             WHERE ' . implode(' AND ', $conditions) . '
             ORDER BY ' . $colonne . ' ' . $ordre . ', p.id ' . $ordre . '
             LIMIT :limite OFFSET :decalage'
        );
        foreach ($parametres as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limite', $parPage, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', ($page - 1) * $parPage, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function conditions(array $criteres): array
    {
        $conditions = ['p.supprime_le IS NULL'];
        $parametres = [];
        if (($criteres['q'] ?? '') !== '') {
            $conditions[] = "p.nom LIKE :recherche ESCAPE '\\'";
            $parametres[':recherche'] = liste_like((string) $criteres['q']);
        }
        if (!empty($criteres['categorie_id'])) {
            $conditions[] = 'p.categorie_id = :categorie_id';
            $parametres[':categorie_id'] = (int) $criteres['categorie_id'];
        }
        if (isset($criteres['disponible']) && in_array((string) $criteres['disponible'], ['0', '1'], true)) {
            $conditions[] = 'p.disponible = :disponible';
            $parametres[':disponible'] = (int) $criteres['disponible'];
        }
        return [$conditions, $parametres];
    }

    public function trouver(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.id, p.nom, p.prix, p.stock, p.categorie_id, p.disponible, c.nom AS categorie
             FROM produit p
             INNER JOIN categorie c ON c.id = p.categorie_id
             WHERE p.id = :id AND p.supprime_le IS NULL'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function creer(array $produit): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO produit (nom, prix, stock, categorie_id, disponible)
             VALUES (:nom, :prix, :stock, :categorie_id, :disponible)'
        );
        $stmt->execute([
            ':nom' => $produit['nom'],
            ':prix' => $produit['prix'],
            ':stock' => $produit['stock'],
            ':categorie_id' => $produit['categorie_id'],
            ':disponible' => $produit['disponible'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function modifier(int $id, array $produit): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE produit
             SET nom = :nom, prix = :prix, stock = :stock,
                 categorie_id = :categorie_id, disponible = :disponible
             WHERE id = :id AND supprime_le IS NULL'
        );
        $stmt->execute([
            ':nom' => $produit['nom'],
            ':prix' => $produit['prix'],
            ':stock' => $produit['stock'],
            ':categorie_id' => $produit['categorie_id'],
            ':disponible' => $produit['disponible'],
            ':id' => $id,
        ]);
    }

    public function categories(): array
    {
        return (new CategorieRepository())->liste();
    }
}
