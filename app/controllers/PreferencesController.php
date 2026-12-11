<?php
require_once __DIR__ . '/../repositories/UtilisateurRepository.php';

class PreferencesController
{
    private UtilisateurRepository $repo;

    public function __construct() { $this->repo = new UtilisateurRepository(); }

    public function detail(): void
    {
        Flight::render('preferences/detail', [
            'preferences' => $this->repo->preference($this->userId()),
            'base' => $this->base(),
            'csrf' => $this->csrf(),
        ]);
    }

    public function enregistrer(): void
    {
        $data = Flight::request()->data;
        $token = is_scalar($data->csrf ?? null) ? (string) $data->csrf : '';
        if (empty($_SESSION['csrf']) || !hash_equals((string) $_SESSION['csrf'], $token)) Autorisation::refuser('Requête invalide. Rechargez le formulaire.');
        $langue = is_scalar($data->langue ?? null) ? (string) $data->langue : '';
        $notifications = isset($data->notifications) && (string) $data->notifications === '1' ? 1 : 0;
        if (!in_array($langue, ['fr', 'mg'], true)) {
            $_SESSION['erreur'] = 'Choisissez une langue disponible.';
            Flight::redirect('/preferences');
            return;
        }
        $this->repo->enregistrerPreference($this->userId(), $langue, $notifications);
        $_SESSION['langue'] = $langue;
        $_SESSION['notifications'] = $notifications;
        $_SESSION['flash'] = 'Préférences enregistrées.';
        Flight::redirect('/preferences');
    }

    private function userId(): int { return (int) ($_SESSION['utilisateur']['id'] ?? 0); }
    private function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
    private function base(): string { return rtrim((string) Flight::request()->base, '/'); }
}
