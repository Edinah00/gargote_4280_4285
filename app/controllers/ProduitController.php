<?php
require_once __DIR__ . '/../repositories/ProduitRepository.php';
require_once __DIR__ . '/../repositories/CategorieRepository.php';
require_once __DIR__ . '/../services/Validator.php';

class ProduitController
{
    private const PAR_PAGE = 10;
    private ProduitRepository $produits;
    private CategorieRepository $categories;

    public function __construct()
    {
        $this->produits = new ProduitRepository();
        $this->categories = new CategorieRepository();
    }

    public function liste(): void
    {
        $recherche = liste_texte('q');
        $categorieId = liste_entier('categorie_id');
        if ($categorieId !== null && !$this->categories->existe($categorieId)) {
            $categorieId = null;
        }
        $disponible = liste_choix('disponible', ['0', '1']);
        $tri = liste_choix('tri', ['nom', 'prix', 'stock', 'categorie'], 'nom');
        $ordre = liste_choix('ordre', ['asc', 'desc'], 'asc');
        $criteres = ['q' => $recherche, 'categorie_id' => $categorieId, 'disponible' => $disponible];
        $triCriteres = $criteres + ['tri' => $tri, 'ordre' => $ordre];
        $total = $this->produits->compter($criteres);
        $nbPages = max(1, (int) ceil($total / self::PAR_PAGE));
        $pageDemandee = filter_var(liste_get('page'), FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
        $page = min((int) $pageDemandee, $nbPages);

        Flight::render('produits/liste', [
            'produits' => $this->produits->liste($page, self::PAR_PAGE, $triCriteres),
            'categories' => $this->produits->categories(),
            'total' => $total,
            'page' => $page,
            'nbPages' => $nbPages,
            'recherche' => $recherche,
            'categorieId' => $categorieId,
            'disponibilite' => $disponible,
            'tri' => $tri,
            'ordre' => $ordre,
            'criteres' => $triCriteres,
            'filtresActifs' => $recherche !== '' || $categorieId !== null || $disponible !== '',
            'base' => $this->base(),
            'peutModifier' => $this->estGestionnaire(),
        ]);
    }

    public function detail(string $id): void
    {
        $produit = $this->produits->trouver((int) $id);
        if ($produit === null) {
            Flight::notFound();
            return;
        }

        Flight::render('produits/detail', [
            'produit' => $produit,
            'base' => $this->base(),
            'peutModifier' => $this->estGestionnaire(),
        ]);
    }

    public function nouveau(): void
    {
        $this->afficherFormulaire([
            'nom' => '', 'prix' => '', 'stock' => '', 'categorie_id' => '', 'disponible' => '1',
        ], [], 'Créer un produit');
    }

    public function creer(): void
    {
        $donnees = $this->donneesFormulaire();
        $this->verifierCsrf($donnees['csrf']);
        $resultat = Validator::validerProduit($donnees, $this->categories);

        if ($resultat['errors']) {
            $this->afficherFormulaire($resultat['values'], $resultat['errors'], 'Créer un produit');
            return;
        }

        $this->produits->creer($resultat['values']);
        $_SESSION['flash'] = 'Produit créé.';
        Flight::redirect('/produits');
    }

    public function modifier(string $id): void
    {
        $produit = $this->trouverOu404((int) $id);
        $this->afficherFormulaire([
            'nom' => $produit['nom'],
            'prix' => (string) $produit['prix'],
            'stock' => (string) $produit['stock'],
            'categorie_id' => (string) $produit['categorie_id'],
            'disponible' => (string) $produit['disponible'],
        ], [], 'Modifier le produit', (int) $id);
    }

    public function mettreAJour(string $id): void
    {
        $id = (int) $id;
        $this->trouverOu404($id);
        $donnees = $this->donneesFormulaire();
        $this->verifierCsrf($donnees['csrf']);
        $resultat = Validator::validerProduit($donnees, $this->categories);

        if ($resultat['errors']) {
            $this->afficherFormulaire($resultat['values'], $resultat['errors'], 'Modifier le produit', $id);
            return;
        }

        $this->produits->modifier($id, $resultat['values']);
        $_SESSION['flash'] = 'Produit modifié.';
        Flight::redirect('/produits');
    }

    private function afficherFormulaire(array $old, array $errors, string $titre, ?int $id = null): void
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
        }
        Flight::render('produits/formulaire', [
            'titreFormulaire' => $titre,
            'old' => $old,
            'errors' => $errors,
            'categories' => $this->produits->categories(),
            'csrf' => $_SESSION['csrf'],
            'base' => $this->base(),
            'id' => $id,
        ]);
    }

    private function donneesFormulaire(): array
    {
        $data = Flight::request()->data;
        $champs = ['nom', 'prix', 'stock', 'categorie_id', 'disponible', 'csrf'];
        $donnees = [];
        foreach ($champs as $champ) {
            $valeur = $data->$champ ?? '';
            $donnees[$champ] = is_scalar($valeur) ? (string) $valeur : '';
        }
        return $donnees;
    }

    private function verifierCsrf(string $jeton): void
    {
        $sessionJeton = (string) ($_SESSION['csrf'] ?? '');
        if ($sessionJeton === '' || !hash_equals($sessionJeton, $jeton)) {
            Flight::halt(403, 'Requête invalide. Rechargez le formulaire.');
        }
    }

    private function trouverOu404(int $id): array
    {
        $produit = $this->produits->trouver($id);
        if ($produit === null) {
            Flight::notFound();
            exit;
        }
        return $produit;
    }

    private function estGestionnaire(): bool
    {
        return mb_strtolower(trim((string) ($_SESSION['utilisateur']['role'] ?? ''))) === 'gestionnaire';
    }

    private function base(): string
    {
        return rtrim((string) Flight::request()->base, '/');
    }
}
