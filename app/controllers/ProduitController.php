<?php
require_once __DIR__ . '/../repositories/ProduitRepository.php';
require_once __DIR__ . '/../repositories/CategorieRepository.php';
require_once __DIR__ . '/../services/Validator.php';
require_once __DIR__ . '/../services/JournalActions.php';
require_once __DIR__ . '/../services/Idempotence.php';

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
        $stockBas = liste_choix('stock_bas', ['1']);
        $tri = liste_choix('tri', ['nom', 'prix', 'stock', 'categorie'], 'nom');
        $ordre = liste_choix('ordre', ['asc', 'desc'], 'asc');
        $criteres = ['q' => $recherche, 'categorie_id' => $categorieId, 'disponible' => $disponible, 'stock_bas' => $stockBas];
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
            'filtresActifs' => $recherche !== '' || $categorieId !== null || $disponible !== '' || $stockBas !== '',
            'base' => $this->base(),
            'peutModifier' => $this->estGestionnaire(),
            'peutVoirCorbeille' => mb_strtolower(trim((string) ($_SESSION['utilisateur']['role'] ?? ''))) === 'administrateur',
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
            'peutVoirCorbeille' => mb_strtolower(trim((string) ($_SESSION['utilisateur']['role'] ?? ''))) === 'administrateur',
        ]);
    }

    public function nouveau(): void
    {
        [$old, $errors] = formulaire_recuperer('produit:nouveau', [
            'nom' => '', 'prix' => '', 'stock' => '', 'categorie_id' => '', 'disponible' => '1',
        ]);
        $this->afficherFormulaire($old, $errors, 'Créer un produit');
    }

    public function creer(): void
    {
        $donnees = $this->donneesFormulaire();
        $this->verifierCsrf($donnees['csrf']);
        if (!Idempotence::reserver($donnees['idempotence'], 'produit_creer')) {
            $_SESSION['flash'] = 'Cette demande a déjà été traitée. Vérifiez le catalogue.';
            Flight::redirect('/produits');
            return;
        }
        $resultat = Validator::validerProduit($donnees, $this->categories);

        if ($resultat['errors']) {
            formulaire_stocker_erreurs('produit:nouveau', $resultat['values'], $resultat['errors']);
            Flight::redirect('/produits/nouveau');
            return;
        }

        $this->produits->creer($resultat['values']);
        $_SESSION['flash'] = 'Produit créé.';
        Flight::redirect('/produits');
    }

    public function modifier(string $id): void
    {
        $produit = $this->trouverOu404((int) $id);
        [$old, $errors] = formulaire_recuperer('produit:modifier:' . (int) $id, [
            'nom' => $produit['nom'],
            'prix' => (string) $produit['prix'],
            'stock' => (string) $produit['stock'],
            'categorie_id' => (string) $produit['categorie_id'],
            'disponible' => (string) $produit['disponible'],
        ]);
        $this->afficherFormulaire($old, $errors, 'Modifier le produit', (int) $id);
    }

    public function mettreAJour(string $id): void
    {
        $id = (int) $id;
        $this->trouverOu404($id);
        $donnees = $this->donneesFormulaire();
        $this->verifierCsrf($donnees['csrf']);
        $resultat = Validator::validerProduit($donnees, $this->categories);

        if ($resultat['errors']) {
            formulaire_stocker_erreurs('produit:modifier:' . $id, $resultat['values'], $resultat['errors']);
            Flight::redirect('/produits/' . $id . '/modifier');
            return;
        }

        $this->produits->modifier($id, $resultat['values']);
        $_SESSION['flash'] = 'Produit modifié.';
        Flight::redirect('/produits');
    }

    public function confirmerSuppression(string $id): void
    {
        $id = (int) $id;
        $produit = $this->trouverOu404($id);
        Flight::render('produits/supprimer', [
            'produit' => $produit,
            'lignesLiees' => $this->produits->compterLignesLiees($id),
            'csrf' => $this->csrf(),
            'base' => $this->base(),
        ]);
    }

    public function supprimer(string $id): void
    {
        $id = (int) $id;
        $this->trouverOu404($id);
        $this->verifierCsrf($this->jetonCsrfRequete());
        try {
            $this->produits->supprimerLogiquement($id);
            JournalActions::enregistrer('produit_supprime_logiquement', 'produit', $id);
        } catch (Throwable $e) {
            $_SESSION['erreur'] = 'Impossible de supprimer le produit.';
            Flight::redirect('/produits');
            return;
        }
        $_SESSION['flash'] = 'Produit supprimé.';
        Flight::redirect('/produits');
    }

    public function listeSupprimes(): void
    {
        Flight::render('produits/supprimes', [
            'produits' => $this->produits->supprimes(),
            'base' => $this->base(),
            'csrf' => $this->csrf(),
        ]);
    }

    public function confirmerSuppressionDefinitive(string $id): void
    {
        $id = (int) $id;
        $produit = $this->trouverSupprimeOu404($id);
        Flight::render('produits/supprimer-definitivement', [
            'produit' => $produit,
            'lignesLiees' => $this->produits->compterLignesLiees($id),
            'csrf' => $this->csrf(),
            'base' => $this->base(),
        ]);
    }

    public function supprimerDefinitivement(string $id): void
    {
        $id = (int) $id;
        $this->verifierCsrf($this->jetonCsrfRequete());
        $this->trouverSupprimeOu404($id);
        $lignes = $this->produits->compterLignesLiees($id);
        if ($lignes > 0) {
            $_SESSION['erreur'] = $this->messageLignesLiees($lignes);
            Flight::redirect('/produits/supprimes');
            return;
        }

        try {
            if (!$this->produits->supprimerDefinitivement($id)) {
                $lignes = $this->produits->compterLignesLiees($id);
                $_SESSION['erreur'] = $lignes > 0
                    ? $this->messageLignesLiees($lignes)
                    : 'Impossible de supprimer définitivement ce produit.';
                Flight::redirect('/produits/supprimes');
                return;
            }
            JournalActions::enregistrer('produit_supprime_definitivement', 'produit', $id);
        } catch (Throwable $e) {
            $lignes = $this->produits->compterLignesLiees($id);
            $_SESSION['erreur'] = $lignes > 0
                ? $this->messageLignesLiees($lignes)
                : 'Impossible de supprimer définitivement ce produit.';
            Flight::redirect('/produits/supprimes');
            return;
        }

        $_SESSION['flash'] = 'Produit supprimé définitivement.';
        Flight::redirect('/produits/supprimes');
    }

    public function restaurer(string $id): void
    {
        $id = (int) $id;
        $this->verifierCsrf($this->jetonCsrfRequete());
        $this->trouverSupprimeOu404($id);
        if ($this->produits->restaurer($id)) {
            JournalActions::enregistrer('produit_restaure', 'produit', $id);
            $_SESSION['flash'] = 'Produit restauré. Les lignes des anciennes commandes restent inchangées.';
        } else {
            $_SESSION['erreur'] = 'Impossible de restaurer ce produit.';
        }
        Flight::redirect('/produits/supprimes');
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
            'idempotence' => $id === null ? Idempotence::nouveau() : '',
        ]);
    }

    private function donneesFormulaire(): array
    {
        $data = Flight::request()->data;
        $champs = ['nom', 'prix', 'stock', 'categorie_id', 'disponible', 'csrf', 'idempotence'];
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
            Autorisation::refuser('Requête invalide. Rechargez le formulaire.');
        }
    }

    private function csrf(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['csrf'];
    }

    private function jetonCsrfRequete(): string
    {
        $valeur = Flight::request()->data->csrf ?? '';
        return is_scalar($valeur) ? (string) $valeur : '';
    }

    private function trouverSupprimeOu404(int $id): array
    {
        $produit = $this->produits->trouverSupprime($id);
        if ($produit === null) {
            Flight::notFound();
            exit;
        }
        return $produit;
    }

    private function messageLignesLiees(int $nombre): string
    {
        return 'Impossible : ' . $nombre . ' ligne' . ($nombre === 1 ? '' : 's') . ' de commande ' . ($nombre === 1 ? 'utilise' : 'utilisent') . ' ce produit';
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
