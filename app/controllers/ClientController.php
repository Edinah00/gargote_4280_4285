<?php
require_once __DIR__ . '/../repositories/ClientRepository.php';

class ClientController
{
    private ClientRepository $repo;

    public function __construct()
    {
        $this->repo = new ClientRepository();
    }

    public function nouveau(): void
    {
        $this->formulaire(['nom' => '', 'email' => '', 'telephone' => ''], []);
    }

    public function creer(): void
    {
        $data = Flight::request()->data;

        if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($data->csrf ?? ''))) {
            Flight::halt(403, 'Requête invalide');
        }

        $old = [
            'nom'       => trim($data->nom ?? ''),
            'email'     => trim($data->email ?? ''),
            'telephone' => trim($data->telephone ?? ''),
        ];
        $errors = $this->valider($old);

        if ($errors) {
            $this->formulaire($old, $errors);
            return;
        }

        $this->repo->creer(
            $old['nom'],
            $old['email'] !== '' ? $old['email'] : null,
            $old['telephone'] !== '' ? $old['telephone'] : null
        );

        // redirection : évite le double envoi
        $_SESSION['flash'] = 'Client créé.';
        Flight::redirect('/clients');
    }

    private function valider(array $d): array
    {
        $errors = [];

        // nom
        if ($d['nom'] === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($d['nom']) > 100) {
            $errors['nom'] = '100 caractères maximum.';
        }

        // email
        if ($d['email'] !== '' &&
            (mb_strlen($d['email']) > 150 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL))) {
            $errors['email'] = 'Adresse e-mail invalide.';
        }

        // téléphone
        if ($d['telephone'] !== '') {
            if (!preg_match('/^\+?[0-9 ]{8,15}$/', $d['telephone'])) {
                $errors['telephone'] = 'Téléphone invalide (8 à 15 chiffres).';
            } elseif ($this->repo->telephoneExiste($d['telephone'])) {
                $errors['telephone'] = 'Ce téléphone existe déjà.';
            }
        }

        return $errors;
    }

    private function formulaire(array $old, array $errors): void
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
        }
        Flight::render('clients/nouveau', [
            'old'    => $old,
            'errors' => $errors,
            'csrf'   => $_SESSION['csrf'],
            'base'   => rtrim(Flight::request()->base, '/'),
        ]);
    }
}