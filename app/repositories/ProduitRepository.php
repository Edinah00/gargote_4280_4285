<?php
require_once __DIR__ . '/CategorieRepository.php';

class ProduitRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Flight::db();
    }

    public function compter(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM produit WHERE supprime_le IS NULL')->fetchColumn();
    }

    public function liste(int $page, int $parPage = 10): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.id, p.nom, p.prix, p.stock, p.categorie_id, p.disponible, c.nom AS categorie
             FROM produit p
             INNER JOIN categorie c ON c.id = p.categorie_id
             WHERE p.supprime_le IS NULL
             ORDER BY p.nom
             LIMIT :limite OFFSET :decalage'
        );
        $stmt->bindValue(':limite', $parPage, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', ($page - 1) * $parPage, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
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
