<?php
require_once __DIR__ . '/../repositories/ClientLectureRepository.php';

class ClientLectureController
{
    private ClientLectureRepository $repo;

    public function __construct()
    {
        $this->repo = new ClientLectureRepository();
    }

    // GET /clients
    public function liste(): void
    {
        // Message affiché une seule fois (posé par Edinah après une création)
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        Flight::render('clients/liste', [
            'clients' => $this->repo->tous(),
            'flash'   => $flash,
            'base'    => rtrim(Flight::request()->base, '/'),
        ]);
    }
}