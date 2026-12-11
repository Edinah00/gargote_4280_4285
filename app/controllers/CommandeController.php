<?php
require_once __DIR__ . '/../repositories/CommandeRepository.php';

class CommandeController
{
    private const PAR_PAGE = 10;
    private CommandeRepository $repo;

    public function __construct()
    {
        $this->repo = new CommandeRepository();
    }

    public function liste(): void
    {
        $utilisateur = Autorisation::utilisateur();
        $role = $this->role();
        $utilisateurId = $role === 'utilisateur' ? (int) $utilisateur['id'] : null;
        $recherche = liste_texte('q');
        $statut = liste_choix('statut', ['en_cours', 'servie', 'payee', 'annulee']);
        $dateDebut = liste_date('date_debut');
        $dateFin = liste_date('date_fin');
        $enRetard = liste_choix('en_retard', ['1']);
        if ($dateDebut !== '' && $dateFin !== '' && $dateDebut > $dateFin) {
            $dateDebut = '';
            $dateFin = '';
        }
        $tri = liste_choix('tri', ['numero', 'date', 'client', 'statut', 'total'], 'date');
        $ordre = liste_choix('ordre', ['asc', 'desc'], 'desc');
        $filtres = ['q' => $recherche, 'statut' => $statut, 'date_debut' => $dateDebut, 'date_fin' => $dateFin, 'en_retard' => $enRetard];
        $criteres = $filtres + ['tri' => $tri, 'ordre' => $ordre];
        $total = $this->repo->compter($utilisateurId, $filtres);
        $nbPages = max(1, (int) ceil($total / self::PAR_PAGE));
        $pageDemandee = filter_var(liste_get('page'), FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
        $page = min((int) $pageDemandee, $nbPages);

        Flight::render('commandes/liste', [
            'commandes' => $this->repo->liste($page, self::PAR_PAGE, $utilisateurId, $criteres),
            'total' => $total,
            'page' => $page,
            'nbPages' => $nbPages,
            'base' => $this->base(),
            'peutCreer' => in_array($role, ['utilisateur', 'gestionnaire'], true),
            'criteres' => $criteres,
            'recherche' => $recherche,
            'filtresActifs' => $recherche !== '' || $statut !== '' || $dateDebut !== '' || $dateFin !== '' || $enRetard !== '',
        ]);
    }

    public function nouveau(): void
    {
        [$old, $errors] = formulaire_recuperer('commande:nouveau', ['client_id' => '', 'quantites' => []]);
        $this->afficherCreation($old, $errors);
    }

    public function creer(): void
    {
        $donnees = $this->donneesFormulaire();
        $this->verifierCsrf($donnees['csrf']);
        if (!$this->consommerJetonCommande($donnees['jeton_commande'])) {
            return;
        }
        $old = ['client_id' => $donnees['client_id'], 'quantites' => $donnees['old_quantites']];
        $clientId = filter_var($donnees['client_id'], FILTER_VALIDATE_INT);
        if ($clientId === false || $clientId < 1) {
            formulaire_stocker_erreurs('commande:nouveau', $old, ['client_id' => 'Choisissez un client existant.']);
            Flight::redirect('/commandes/nouveau');
            return;
        }

        try {
            $utilisateur = Autorisation::utilisateur();
            $this->repo->creer((int) $clientId, (int) $utilisateur['id'], $donnees['quantites']);
            $_SESSION['flash'] = 'Commande créée.';
            Flight::redirect('/commandes');
        } catch (CommandeException $e) {
            formulaire_stocker_erreurs('commande:nouveau', $old, $e->erreurs());
            Flight::redirect('/commandes/nouveau');
        }
    }

    public function detail(string $id): void
    {
        $commande = $this->commandeAccessible((int) $id);
        $statut = $commande['statut'];
        $role = $this->role();
        $estProprietaire = (int) $commande['utilisateur_id'] === (int) (Autorisation::utilisateur()['id'] ?? 0);
        $gestionnaire = $role === 'gestionnaire';
        $peutServir = $statut === 'en_cours' && ($gestionnaire || ($role === 'utilisateur' && $estProprietaire));
        $peutModifier = $peutServir && in_array($role, ['utilisateur', 'gestionnaire'], true);
        $peutPayer = $gestionnaire && $statut === 'servie';
        $peutAnnuler = $gestionnaire && in_array($statut, ['en_cours', 'servie'], true);
        if ($peutServir || $peutPayer || $peutAnnuler) {
            $this->csrf();
        }

        Flight::render('commandes/detail', [
            'commande' => $commande,
            'lignes' => $this->repo->lignes((int) $id),
            'historique' => $this->repo->historique((int) $id),
            'base' => $this->base(),
            'csrf' => $_SESSION['csrf'] ?? '',
            'peutModifier' => $peutModifier,
            'peutServir' => $peutServir,
            'peutPayer' => $peutPayer,
            'peutAnnuler' => $peutAnnuler,
        ]);
    }

    public function modifier(string $id): void
    {
        $commande = $this->commandeAccessible((int) $id);
        if ($commande['statut'] !== 'en_cours') {
            Autorisation::refuser('Cette commande n’est plus modifiable.');
        }
        $quantites = [];
        foreach ($this->repo->lignes((int) $id) as $ligne) {
            $quantites[(string) $ligne['produit_id']] = (string) $ligne['quantite'];
        }
        [$old, $errors] = formulaire_recuperer('commande:modifier:' . (int) $id, ['quantites' => $quantites]);
        $this->afficherModification((int) $id, $old, $errors);
    }

    public function mettreAJour(string $id): void
    {
        $id = (int) $id;
        $commande = $this->commandeAccessible($id);
        if ($commande['statut'] !== 'en_cours') {
            Autorisation::refuser('Cette commande n’est plus modifiable.');
        }
        $donnees = $this->donneesFormulaire();
        $this->verifierCsrf($donnees['csrf']);
        $old = ['quantites' => $donnees['old_quantites']];
        try {
            $this->repo->modifier($id, $donnees['quantites']);
            $_SESSION['flash'] = 'Commande modifiée.';
            Flight::redirect('/commandes');
        } catch (CommandeException $e) {
            formulaire_stocker_erreurs('commande:modifier:' . $id, $old, $e->erreurs());
            Flight::redirect('/commandes/' . $id . '/modifier');
        }
    }

    public function changerStatut(string $id): void
    {
        $id = (int) $id;
        $commande = $this->commandeAccessible($id);
        $donnees = Flight::request()->data;
        $csrf = is_scalar($donnees->csrf ?? null) ? (string) $donnees->csrf : '';
        $this->verifierCsrf($csrf);
        $nouveauStatut = is_scalar($donnees->statut ?? null) ? (string) $donnees->statut : '';
        $role = $this->role();
        Autorisation::verifierDroitTransitionCommande($nouveauStatut);

        $ancienStatut = $commande['statut'];
        if ($role === 'utilisateur' && $ancienStatut !== 'en_cours') {
            $_SESSION['erreur'] = 'Seules vos commandes en cours peuvent passer au statut servie.';
            Flight::redirect('/commandes/' . $id);
            return;
        }

        try {
            $this->repo->changerStatut($id, $nouveauStatut);
            $_SESSION['flash'] = 'Statut de la commande mis à jour.';
        } catch (CommandeException $e) {
            $_SESSION['erreur'] = $e->getMessage();
        }
        Flight::redirect('/commandes/' . $id);
    }

    private function afficherCreation(array $old, array $errors): void
    {
        $this->csrf();
        Flight::render('commandes/nouveau', [
            'clients' => $this->repo->clientsDisponibles(),
            'produits' => $this->repo->produitsDisponibles(),
            'old' => $old,
            'errors' => $errors,
            'csrf' => $_SESSION['csrf'],
            'jetonCommande' => $this->creerJetonCommande(),
            'base' => $this->base(),
        ]);
    }

    private function afficherModification(int $id, array $old, array $errors): void
    {
        $this->csrf();
        $quantites = [];
        foreach ($this->repo->lignes($id) as $ligne) {
            $quantites[(string) $ligne['produit_id']] = (string) $ligne['quantite'];
        }
        $old['quantites'] += $quantites;
        Flight::render('commandes/modifier', [
            'commande' => $this->repo->trouver($id),
            'lignes' => $this->repo->produitsPourModification($id),
            'old' => $old,
            'errors' => $errors,
            'csrf' => $_SESSION['csrf'],
            'base' => $this->base(),
        ]);
    }

    private function donneesFormulaire(): array
    {
        $data = Flight::request()->data;
        $clientId = $data->client_id ?? '';
        $csrf = $data->csrf ?? '';
        $jetonCommande = $data->jeton_commande ?? '';
        $quantites = $data->quantites ?? [];
        $oldQuantites = [];
        if (is_array($quantites)) {
            foreach ($quantites as $id => $quantite) {
                $oldQuantites[(string) $id] = is_scalar($quantite) ? (string) $quantite : '';
            }
        }
        return [
            'client_id' => is_scalar($clientId) ? (string) $clientId : '',
            'csrf' => is_scalar($csrf) ? (string) $csrf : '',
            'jeton_commande' => is_scalar($jetonCommande) ? (string) $jetonCommande : '',
            'quantites' => is_array($quantites) ? $quantites : [],
            'old_quantites' => $oldQuantites,
        ];
    }

    private function commandeAccessible(int $id): array
    {
        $commande = $this->repo->trouver($id);
        if ($commande === null) {
            Flight::notFound();
            exit;
        }
        $utilisateur = Autorisation::utilisateur();
        if ($this->role() === 'utilisateur' && (int) $commande['utilisateur_id'] !== (int) $utilisateur['id']) {
            Autorisation::refuser('Cette commande appartient à un autre utilisateur.');
        }
        return $commande;
    }

    private function verifierCsrf(string $jeton): void
    {
        $sessionJeton = (string) ($_SESSION['csrf'] ?? '');
        if ($sessionJeton === '' || !hash_equals($sessionJeton, $jeton)) {
            Autorisation::refuser('Requête invalide. Rechargez le formulaire.');
        }
    }

    private function csrf(): void
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
        }
    }

    private function creerJetonCommande(): string
    {
        if (!isset($_SESSION['jetons_commande']) || !is_array($_SESSION['jetons_commande'])) {
            $_SESSION['jetons_commande'] = [];
        }
        $jeton = bin2hex(random_bytes(32));
        $_SESSION['jetons_commande'][$jeton] = true;
        while (count($_SESSION['jetons_commande']) > 10) {
            array_shift($_SESSION['jetons_commande']);
        }
        return $jeton;
    }

    private function consommerJetonCommande(string $jeton): bool
    {
        if ($jeton === '' || empty($_SESSION['jetons_commande'][$jeton])) {
            $_SESSION['flash'] = 'Cette commande est déjà enregistrée';
            Flight::redirect('/commandes');
            return false;
        }
        unset($_SESSION['jetons_commande'][$jeton]);
        return true;
    }

    private function role(): string
    {
        return mb_strtolower(trim((string) (Autorisation::utilisateur()['role'] ?? '')));
    }

    private function base(): string
    {
        return rtrim((string) Flight::request()->base, '/');
    }
}
