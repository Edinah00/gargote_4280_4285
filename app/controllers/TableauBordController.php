<?php
require_once __DIR__ . '/../repositories/TableauBordRepository.php';

class TableauBordController
{
    private TableauBordRepository $repo;

    public function __construct()
    {
        $this->repo = new TableauBordRepository();
    }

    public function afficher(): void
    {
        $role = mb_strtolower(trim((string) (Autorisation::utilisateur()['role'] ?? '')));
        $base = rtrim((string) Flight::request()->base, '/');

        if ($role === 'gestionnaire') {
            Flight::render('tableau-de-bord/gestionnaire', [
                'indicateurs' => $this->repo->indicateursGestionnaire(),
                'base' => $base,
            ]);
            return;
        }
        if ($role === 'administrateur') {
            Flight::render('tableau-de-bord/administrateur', [
                'indicateurs' => $this->repo->indicateursAdministrateur(),
                'base' => $base,
            ]);
            return;
        }
        Autorisation::refuser('Le tableau de bord est réservé au gestionnaire et à l’administrateur.');
    }
}
