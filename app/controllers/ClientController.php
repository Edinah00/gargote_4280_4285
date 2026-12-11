<?php
require_once __DIR__ . '/../repositories/ClientRepository.php';
require_once __DIR__ . '/../services/JournalActions.php';
require_once __DIR__ . '/../services/Idempotence.php';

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
        [$old, $errors] = formulaire_recuperer('client:nouveau', ['nom' => '', 'email' => '', 'telephone' => '']);
        $this->formulaire('clients/nouveau', $old, $errors);
    }

    public function creer(): void
    {
        $this->verifierCsrf();
        $dataRequete = Flight::request()->data;
        $jeton = is_scalar($dataRequete->idempotence ?? null) ? (string) $dataRequete->idempotence : '';
        if (!Idempotence::reserver($jeton, 'client_creer')) {
            $_SESSION['flash'] = 'Cette demande a déjà été traitée. Vérifiez la liste des clients.';
            Flight::redirect('/clients');
            return;
        }
        $old = $this->saisie();
        $errors = $this->valider($old);

        if ($errors) {
            formulaire_stocker_erreurs('client:nouveau', $old, $errors);
            Flight::redirect('/clients/nouveau');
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
        [$old, $errors] = formulaire_recuperer('client:modifier:' . (int) $id, $old);
        $this->formulaire('clients/modifier', $old, $errors, (int) $id);
    }

    public function mettreAJour($id): void
    {
        $id = (int) $id;
        $this->trouverOu404($id);
        $this->verifierCsrf();

        $old = $this->saisie();
        $errors = $this->valider($old, $id);

        if ($errors) {
            formulaire_stocker_erreurs('client:modifier:' . $id, $old, $errors);
            Flight::redirect('/clients/' . $id . '/modifier');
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
            Autorisation::refuser('Requête invalide. Rechargez le formulaire.');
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
            'idempotence' => $vue === 'clients/nouveau' ? Idempotence::nouveau() : '',
        ]);
    }
        // suppression
    public function confirmerSuppression($id): void
    {
        $id = (int) $id;
        $client = $this->trouverOu404($id);
        Flight::render('clients/supprimer', [
            'client' => $client,
            'commandesLiees' => $this->repo->compterCommandesLiees($id),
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
            JournalActions::enregistrer('client_supprime_logiquement', 'client', $id);
        } catch (Throwable $e) {
            $_SESSION['erreur'] = 'Impossible de supprimer le client.';
            Flight::redirect('/clients');
            return;
        }

        $_SESSION['flash'] = 'Client supprimé.';
        Flight::redirect('/clients');
    }

    public function listeSupprimes(): void
    {
        Flight::render('clients/supprimes', [
            'clients' => $this->repo->supprimes(),
            'base' => $this->base(),
            'csrf' => $this->csrf(),
        ]);
    }

    public function confirmerSuppressionDefinitive($id): void
    {
        $id = (int) $id;
        $client = $this->trouverSupprimeOu404($id);
        Flight::render('clients/supprimer-definitivement', [
            'client' => $client,
            'commandesLiees' => $this->repo->compterCommandesLiees($id),
            'csrf' => $this->csrf(),
            'base' => $this->base(),
        ]);
    }

    public function supprimerDefinitivement($id): void
    {
        $id = (int) $id;
        $this->verifierCsrf();
        $this->trouverSupprimeOu404($id);
        $commandes = $this->repo->compterCommandesLiees($id);
        if ($commandes > 0) {
            $_SESSION['erreur'] = $this->messageCommandesLiees($commandes);
            Flight::redirect('/clients/supprimes');
            return;
        }

        try {
            if (!$this->repo->supprimerDefinitivement($id)) {
                $commandes = $this->repo->compterCommandesLiees($id);
                $_SESSION['erreur'] = $commandes > 0
                    ? $this->messageCommandesLiees($commandes)
                    : 'Impossible de supprimer définitivement ce client.';
                Flight::redirect('/clients/supprimes');
                return;
            }
            JournalActions::enregistrer('client_supprime_definitivement', 'client', $id);
        } catch (Throwable $e) {
            $commandes = $this->repo->compterCommandesLiees($id);
            $_SESSION['erreur'] = $commandes > 0
                ? $this->messageCommandesLiees($commandes)
                : 'Impossible de supprimer définitivement ce client.';
            Flight::redirect('/clients/supprimes');
            return;
        }

        $_SESSION['flash'] = 'Client supprimé définitivement.';
        Flight::redirect('/clients/supprimes');
    }

    public function restaurer($id): void
    {
        $id = (int) $id;
        $this->verifierCsrf();
        $this->trouverSupprimeOu404($id);
        if ($this->repo->restaurer($id)) {
            JournalActions::enregistrer('client_restaure', 'client', $id);
            $_SESSION['flash'] = 'Client restauré. Ses commandes associées restent inchangées.';
        } else {
            $_SESSION['erreur'] = 'Impossible de restaurer ce client.';
        }
        Flight::redirect('/clients/supprimes');
    }

    private function trouverSupprimeOu404(int $id): array
    {
        $client = $this->repo->trouverSupprime($id);
        if ($client === null) {
            Flight::notFound();
            exit;
        }
        return $client;
    }

    private function messageCommandesLiees(int $nombre): string
    {
        return 'Impossible : ' . $nombre . ' commande' . ($nombre === 1 ? '' : 's') . ' ' . ($nombre === 1 ? 'utilise' : 'utilisent') . ' ce client';
    }

}
