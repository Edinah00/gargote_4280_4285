<?php
require_once __DIR__ . '/../repositories/ClientLectureRepository.php';

class ClientLectureController
{
    private ClientLectureRepository $repo;

    public function __construct()
    {
        $this->repo = new ClientLectureRepository();
    }

    private const PAR_PAGE = 5;

    // GET /clients?page=2
    public function liste(): void
    {
        $total      = $this->repo->compter();
        $nbPages    = max(1, (int) ceil($total / self::PAR_PAGE));

        // Le numéro vient de l'adresse : on le contrôle toujours
        $demandee = filter_var(
            Flight::request()->query->page ?? 1,
            FILTER_VALIDATE_INT,
            ['options' => ['default' => 1, 'min_range' => 1]]
        );
        $page = min($demandee, $nbPages);   // jamais au-delà de la dernière page

        Flight::render('clients/liste', [
            'clients'  => $this->repo->page($page, self::PAR_PAGE),
            'page'     => $page,
            'nbPages'  => $nbPages,
            'total'    => $total,
            'peutEcrire' => in_array(mb_strtolower(trim((string) (Autorisation::utilisateur()['role'] ?? ''))), ['utilisateur', 'gestionnaire'], true),
            'peutSupprimer' => mb_strtolower(trim((string) (Autorisation::utilisateur()['role'] ?? ''))) === 'gestionnaire',
            'base'     => rtrim(Flight::request()->base, '/'),
        ]);
    }
    // GET /clients/@id
    public function detail(string $id): void
    {
        $client = $this->repo->trouver((int) $id);

        if ($client === null) {
            Flight::notFound();   // identifiant inexistant : 404
            return;
        }

        Flight::render('clients/detail', [
            'client'    => $client,
            'commandes' => $this->repo->commandesDuClient((int) $id),
            'base'      => rtrim(Flight::request()->base, '/'),
        ]);
    }
}
