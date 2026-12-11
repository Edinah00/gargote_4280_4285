<?php
require_once __DIR__ . '/../repositories/ClientRepository.php';

class ClientController
{
    private ClientRepository $repo;

    public function __construct()
    {
        $this->repo = new ClientRepository();
    }

    // création
    public function nouveau(): void
    {
        $this->formulaire('clients/nouveau', ['nom' => '', 'email' => '', 'telephone' => ''], []);
    }

    public function creer(): void
    {
        $this->verifierCsrf();
        $old = $this->saisie();
        $errors = $this->valider($old);

        if ($errors) {
            $this->formulaire('clients/nouveau', $old, $errors);
            return;
        }

        try {
            $this->repo->creer($old['nom'], $this->nul($old['email']), $this->nul($old['telephone']));
        } catch (Throwable $e) {
            $_SESSION['erreur'] = 'Impossible de créer le client.';
            Flight::redirect('/clients');
            return;
        }

        // redirection : évite le double envoi
        $_SESSION['flash'] = 'Client créé.';
        Flight::redirect('/clients');
    }

    // modification
    public function modifier($id): void
    {
        $client = $this->trouverOu404((int) $id);
        $old = [
            'nom'       => $client['nom'],
            'email'     => $client['email'] ?? '',
            'telephone' => $client['telephone'] ?? '',
        ];
        $this->formulaire('clients/modifier', $old, [], (int) $id);
    }

    public function mettreAJour($id): void
    {
        $id = (int) $id;
        $this->trouverOu404($id);
        $this->verifierCsrf();

        $old = $this->saisie();
        $errors = $this->valider($old, $id);

        if ($errors) {
            $this->formulaire('clients/modifier', $old, $errors, $id);
            return;
        }

        try {
            $this->repo->modifier($id, $old['nom'], $this->nul($old['email']), $this->nul($old['telephone']));
        } catch (Throwable $e) {
            $_SESSION['erreur'] = 'Impossible de modifier le client.';
            Flight::redirect('/clients');
            return;
        }

        $_SESSION['flash'] = 'Client modifié.';
        Flight::redirect('/clients');
    }


    // outils
    private function trouverOu404(int $id): array
    {
        $client = $this->repo->trouver($id);
        if (!$client) {
            Flight::notFound();
            exit;
        }
        return $client;
    }

    private function saisie(): array
    {
        $data = Flight::request()->data;
        $valeur = static function (string $nom) use ($data): string {
            $brut = $data->$nom ?? '';
            return is_scalar($brut) ? trim((string) $brut) : '';
        };
        return [
            'nom'       => $valeur('nom'),
            'email'     => $valeur('email'),
            'telephone' => $valeur('telephone'),
        ];
    }

    private function nul(string $v): ?string
    {
        return $v !== '' ? $v : null;
    }

    private function valider(array $d, ?int $id = null): array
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
            } elseif ($this->repo->telephoneExiste($d['telephone'], $id)) {
                $errors['telephone'] = 'Ce téléphone existe déjà.';
            }
        }

        return $errors;
    }

    private function csrf(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['csrf'];
    }

    private function verifierCsrf(): void
    {
        $brut = Flight::request()->data->csrf ?? '';
        $token = is_scalar($brut) ? (string) $brut : '';
        $sessionToken = (string) ($_SESSION['csrf'] ?? '');
        if ($sessionToken === '' || !hash_equals($sessionToken, $token)) {
            Flight::halt(403, 'Requête invalide');
        }
    }

    private function base(): string
    {
        return rtrim(Flight::request()->base, '/');
    }

    private function formulaire(string $vue, array $old, array $errors, ?int $id = null): void
    {
        Flight::render($vue, [
            'old'    => $old,
            'errors' => $errors,
            'csrf'   => $this->csrf(),
            'base'   => $this->base(),
            'id'     => $id,
        ]);
    }
        // suppression
    public function confirmerSuppression($id): void
    {
        $client = $this->trouverOu404((int) $id);
        Flight::render('clients/supprimer', [
            'client' => $client,
            'csrf'   => $this->csrf(),
            'base'   => $this->base(),
        ]);
    }

    public function supprimer($id): void
    {
        $id = (int) $id;
        $this->trouverOu404($id);
        $this->verifierCsrf();

        try {
            $this->repo->supprimer($id);
        } catch (Throwable $e) {
            $_SESSION['erreur'] = 'Impossible de supprimer le client.';
            Flight::redirect('/clients');
            return;
        }

        $_SESSION['flash'] = 'Client supprimé.';
        Flight::redirect('/clients');
    }

}
