<?php
require_once __DIR__ . '/../repositories/JournalRepository.php';

class JournalController
{
    private JournalRepository $repo;

    public function __construct()
    {
        $this->repo = new JournalRepository();
    }

    public function liste(): void
    {
        $cheminDemande = (string) parse_url(Flight::request()->url, PHP_URL_PATH);
        $baseDemande = rtrim((string) Flight::request()->base, '/');
        if ($baseDemande !== '' && strpos($cheminDemande, $baseDemande) === 0) $cheminDemande = substr($cheminDemande, strlen($baseDemande));
        $cheminRoute = $cheminDemande === '/admin/journal' ? '/admin/journal' : '/journal';
        $page = filter_var(liste_get('page'), FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
        $parPage = 25;
        $action = liste_texte('action', 80);
        $utilisateurId = liste_entier('utilisateur_id');
        $debut = liste_date('date_debut');
        $fin = liste_date('date_fin');
        $criteresUrl = ['action' => $action, 'utilisateur_id' => $utilisateurId, 'date_debut' => $debut, 'date_fin' => $fin];
        $criteres = [
            'action' => $action,
            'utilisateur_id' => $utilisateurId,
            'date_debut' => $debut,
            'date_fin' => $fin,
        ];
        $total = $this->repo->compter($criteres);
        $entrees = $this->repo->liste($criteres, (int) $page, $parPage);
        $actions = $this->repo->actions();
        $utilisateurs = $this->repo->utilisateurs();
        Flight::render('journal/liste', [
            'entrees' => $entrees, 'actions' => $actions, 'utilisateurs' => $utilisateurs,
            'filtres' => compact('action', 'utilisateurId', 'debut', 'fin'), 'criteresUrl' => $criteresUrl, 'total' => $total,
            'page' => (int) $page, 'nbPages' => max(1, (int) ceil($total / $parPage)),
            'cheminRoute' => $cheminRoute,
            'base' => rtrim((string) Flight::request()->base, '/'),
        ]);
    }
}
