<?php
require_once __DIR__ . '/../models/TableauBordModel.php';

class TableauBordController
{
    private TableauBordModel $model;

    public function __construct()
    {
        $this->model = new TableauBordModel();
    }

    public function afficher(): void
    {
        $role = mb_strtolower(trim((string) (Autorisation::utilisateur()['role'] ?? '')));
        $base = rtrim((string) Flight::request()->base, '/');
        $periodeDemandee = Flight::request()->query->periode ?? '7j';
        $periodeDemandee = is_scalar($periodeDemandee) ? (string) $periodeDemandee : '7j';
        $periode = in_array($periodeDemandee, ['7j', '30j', '12m'], true) ? $periodeDemandee : '7j';

        if ($role === 'gestionnaire') {
            Flight::render('tableau-de-bord/gestionnaire', [
                'indicateurs' => $this->model->indicateursGestionnaire($periode),
                'periode' => $periode,
                'base' => $base,
            ]);
            return;
        }
        if ($role === 'administrateur') {
            Flight::render('tableau-de-bord/administrateur', [
                'indicateurs' => $this->model->indicateursAdministrateur($periode),
                'periode' => $periode,
                'base' => $base,
            ]);
            return;
        }
        Autorisation::refuser('Le tableau de bord est réservé au gestionnaire et à l’administrateur.');
    }
}
