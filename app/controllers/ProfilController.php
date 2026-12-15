<?php
require_once __DIR__ . '/../repositories/UtilisateurRepository.php';
require_once __DIR__ . '/../services/EmailSimule.php';
require_once __DIR__ . '/../services/JournalActions.php';

class ProfilController
{
    private UtilisateurRepository $repo;

    public function __construct()
    {
        $this->repo = new UtilisateurRepository();
    }

    public function detail(): void
    {
        $profil = $this->profilConnecte();
        Flight::render('profil/detail', [
            'profil' => $profil,
            'base' => $this->base(),
        ]);
    }

    public function modifier(): void
    {
        $profil = $this->profilConnecte();
        [$old, $errors] = formulaire_recuperer('profil:modifier', [
            'nom_utilisateur' => $profil['nom_utilisateur'],
            'email' => $profil['email'],
        ]);
        $this->afficherFormulaire($old, $errors);
    }

    public function enregistrer(): void
    {
        $id = $this->idConnecte();
        $data = Flight::request()->data;
        $token = is_scalar($data->csrf ?? null) ? (string) $data->csrf : '';
        if (empty($_SESSION['csrf']) || !hash_equals((string) $_SESSION['csrf'], $token)) {
            Autorisation::refuser('Requête invalide. Rechargez le formulaire.');
        }

        $old = [
            'nom_utilisateur' => is_scalar($data->nom_utilisateur ?? null) ? trim((string) $data->nom_utilisateur) : '',
            'email' => is_scalar($data->email ?? null) ? mb_strtolower(trim((string) $data->email)) : '',
        ];
        $ancien = is_scalar($data->ancien_mot_de_passe ?? null) ? (string) $data->ancien_mot_de_passe : '';
        $nouveau = is_scalar($data->nouveau_mot_de_passe ?? null) ? (string) $data->nouveau_mot_de_passe : '';
        $confirmation = is_scalar($data->confirmation_mot_de_passe ?? null) ? (string) $data->confirmation_mot_de_passe : '';

        $profil = $this->repo->trouverProfil($id);
        if ($profil === null) {
            $this->sessionExpiree();
        }

        $errors = $this->valider($old, $ancien, $nouveau, $confirmation, $profil, $id);
        if ($errors) {
            formulaire_stocker_erreurs('profil:modifier', $old, $errors);
            Flight::redirect('/profil/modifier');
            return;
        }

        $hash = $nouveau !== '' ? password_hash($nouveau, PASSWORD_DEFAULT) : null;
        try {
            $emailChange = $old['email'] !== $profil['email'];
            $this->repo->mettreAJourProfil($id, $old['nom_utilisateur'], $profil['email'], $hash);
            if ($emailChange) {
                $this->repo->demanderChangementEmail($id, $old['email']);
                $jeton = bin2hex(random_bytes(32));
                $this->repo->enregistrerJeton('jeton_verification_email', $id, hash('sha256', $jeton), date('Y-m-d H:i:s', time() + 86400), $old['email']);
                EmailSimule::envoyer($old['email'], 'Confirmez votre nouvelle adresse e-mail', $this->base() . '/email-verification/' . $jeton);
            }
        } catch (ConflitEmailException $e) {
            // Protège aussi contre une collision d'e-mail entre la validation et l'UPDATE.
            formulaire_stocker_erreurs('profil:modifier', $old, ['email' => 'Cette adresse e-mail est déjà utilisée.']);
            Flight::redirect('/profil/modifier');
            return;
        }

        JournalActions::enregistrer($hash !== null ? 'profil_et_mot_de_passe_modifies' : 'profil_modifie', 'utilisateur', $id);
        if ($emailChange) JournalActions::enregistrer('email_changement_demande', 'utilisateur', $id);

        $_SESSION['utilisateur']['nom'] = $old['nom_utilisateur'];
        $_SESSION['flash'] = $emailChange
            ? 'Profil mis à jour. Votre nouvelle adresse sera appliquée après sa vérification.'
            : 'Profil mis à jour.';
        Flight::redirect('/profil');
    }

    private function valider(array $old, string $ancien, string $nouveau, string $confirmation, array $profil, int $id): array
    {
        $errors = [];
        if (mb_strlen($old['nom_utilisateur']) < 2 || mb_strlen($old['nom_utilisateur']) > 50) {
            $errors['nom_utilisateur'] = 'Le nom doit contenir entre 2 et 50 caractères.';
        }
        if ($old['email'] === '' || mb_strlen($old['email']) > 150 || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresse e-mail invalide.';
        } elseif ($this->repo->emailUtiliseParAutre($old['email'], $id)) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        $changementMdp = $ancien !== '' || $nouveau !== '' || $confirmation !== '';
        if ($changementMdp) {
            if ($ancien === '' || !password_verify($ancien, $profil['mot_de_passe_hash'])) {
                $errors['ancien_mot_de_passe'] = 'Le mot de passe actuel est incorrect.';
            }
            if (mb_strlen($nouveau) < 8) {
                $errors['nouveau_mot_de_passe'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
            } elseif (strlen($nouveau) > 72) {
                $errors['nouveau_mot_de_passe'] = 'Le mot de passe est trop long (72 octets maximum).';
            }
            if (!hash_equals($nouveau, $confirmation)) {
                $errors['confirmation_mot_de_passe'] = 'La confirmation ne correspond pas au nouveau mot de passe.';
            }
        }
        return $errors;
    }

    private function afficherFormulaire(array $old, array $errors): void
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        Flight::render('profil/modifier', [
            'old' => $old,
            'errors' => $errors,
            'csrf' => $_SESSION['csrf'],
            'base' => $this->base(),
        ]);
    }

    private function profilConnecte(): array
    {
        $profil = $this->repo->trouverProfil($this->idConnecte());
        if ($profil === null) {
            $this->sessionExpiree();
        }
        unset($profil['mot_de_passe_hash']);
        return $profil;
    }

    private function idConnecte(): int
    {
        $id = filter_var($_SESSION['utilisateur']['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            $this->sessionExpiree();
        }
        return (int) $id;
    }

    private function sessionExpiree(): void
    {
        $_SESSION = [];
        $_SESSION['flash'] = 'Votre session a expiré. Veuillez vous reconnecter.';
        Flight::redirect('/connexion');
        exit;
    }

    private function base(): string
    {
        return rtrim((string) Flight::request()->base, '/');
    }
}
