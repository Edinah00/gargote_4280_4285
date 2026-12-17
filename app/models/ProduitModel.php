<?php
require_once __DIR__ . '/CategorieModel.php';

class ProduitModel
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
        if (!empty($criteres['stock_bas'])) {
            $conditions[] = "p.stock <= CAST((SELECT valeur FROM parametre_application WHERE cle = 'seuil_stock_bas') AS INTEGER)";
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

    public function supprimerLogiquement(int $id): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE produit SET supprime_le = :supprime_le WHERE id = :id AND supprime_le IS NULL'
        );
        $stmt->execute([':supprime_le' => date('Y-m-d H:i:s'), ':id' => $id]);
    }

    public function supprimes(): array
    {
        $stmt = $this->pdo->query(
            'SELECT p.id, p.nom, p.prix, p.stock, p.disponible, p.supprime_le, c.nom AS categorie,
                    COUNT(lc.id) AS lignes_liees
             FROM produit p
             INNER JOIN categorie c ON c.id = p.categorie_id
             LEFT JOIN ligne_commande lc ON lc.produit_id = p.id
             WHERE p.supprime_le IS NOT NULL
             GROUP BY p.id
             ORDER BY p.supprime_le DESC, p.id DESC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function trouverSupprime(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.id, p.nom, p.prix, p.stock, p.disponible, p.supprime_le, c.nom AS categorie,
                    COUNT(lc.id) AS lignes_liees
             FROM produit p
             INNER JOIN categorie c ON c.id = p.categorie_id
             LEFT JOIN ligne_commande lc ON lc.produit_id = p.id
             WHERE p.id = :id AND p.supprime_le IS NOT NULL
             GROUP BY p.id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function compterLignesLiees(int $id): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM ligne_commande WHERE produit_id = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function supprimerDefinitivement(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM produit
             WHERE id = :id AND supprime_le IS NOT NULL
               AND NOT EXISTS (SELECT 1 FROM ligne_commande WHERE ligne_commande.produit_id = produit.id)'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() === 1;
    }

    public function restaurer(int $id): bool
    {
        $stmt = $this->pdo->prepare('UPDATE produit SET supprime_le = NULL WHERE id = :id AND supprime_le IS NOT NULL');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() === 1;
    }

    public function categories(): array
    {
        return (new CategorieModel())->liste();
    }

    // ---- validation du formulaire produit (ancien Validator::validerProduit) ----
    public function valider(array $input): array {
        $categories = new CategorieModel();
        $values = [
            'nom' => trim((string)($input['nom'] ?? '')),
            'prix' => trim((string)($input['prix'] ?? '')),
            'stock' => trim((string)($input['stock'] ?? '')),
            'categorie_id' => trim((string)($input['categorie_id'] ?? '')),
            'disponible' => (string)($input['disponible'] ?? ''),
        ];
        $errors = [];

        if ($values['nom'] === '' || mb_strlen($values['nom']) > 100) {
            $errors['nom'] = 'Le nom est obligatoire et doit contenir au maximum 100 caractères.';
        }

        $prix = filter_var($values['prix'], FILTER_VALIDATE_INT);
        if ($prix === false || $prix < 0) {
            $errors['prix'] = 'Le prix doit être un nombre entier positif ou nul.';
        }

        $stock = filter_var($values['stock'], FILTER_VALIDATE_INT);
        if ($stock === false || $stock < 0) {
            $errors['stock'] = 'Le stock doit être un nombre entier positif ou nul.';
        }

        $categorieId = filter_var($values['categorie_id'], FILTER_VALIDATE_INT);
        if ($categorieId === false || $categorieId < 1 || !$categories->existe((int)$categorieId)) {
            $errors['categorie_id'] = 'Choisissez une catégorie valide.';
        }

        if (!in_array($values['disponible'], ['0', '1'], true)) {
            $errors['disponible'] = 'Choisissez une disponibilité valide.';
        }

        if (!$errors) {
            $values['prix'] = (int)$prix;
            $values['stock'] = (int)$stock;
            $values['categorie_id'] = (int)$categorieId;
            $values['disponible'] = (int)$values['disponible'];
        }

        return ['values' => $values, 'errors' => $errors];
    }
}
