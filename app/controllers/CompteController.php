<?php
require_once __DIR__ . '/../repositories/UtilisateurRepository.php';
require_once __DIR__ . '/../services/EmailSimule.php';
require_once __DIR__ . '/../services/JournalActions.php';

class CompteController
{
    private UtilisateurRepository $repo;
    // Hash valide sans importance (celui d'un compte de démonstration) : sert à
    // faire le même travail de calcul quand l'e-mail n'existe pas.
    private const FAUX_HASH = '$2y$10$jZc3fwHfBpmv4/4kgsnUi.f4Hukg7ve8Yo7HjF.Q2S/9JySTmG2Z6';
    public function __construct()
    {
        $this->repo = new UtilisateurRepository();
    }

    // GET /inscription
    public function formulaireInscription(): void
    {
        [$old, $errors] = formulaire_recuperer('auth:inscription', ['nom_utilisateur' => '', 'email' => '']);
        $this->afficherInscription($old, $errors);
    }

    // POST /inscription
    public function inscrire(): void
    {
        $data = Flight::request()->data;
        $csrf = $this->chaine($data->csrf ?? '');

        $sessionCsrf = (string) ($_SESSION['csrf'] ?? '');
        if ($sessionCsrf === '' || !hash_equals($sessionCsrf, $csrf)) {
            Autorisation::refuser('Requête invalide. Rechargez le formulaire.');
        }

        $old = [
            'nom_utilisateur' => trim($this->chaine($data->nom_utilisateur ?? '')),
            'email'           => mb_strtolower(trim($this->chaine($data->email ?? ''))),
        ];
        $mdp          = $this->chaine($data->mot_de_passe ?? '');
        $confirmation = $this->chaine($data->confirmation ?? '');

        $errors = $this->valider($old, $mdp, $confirmation);
        if ($errors) {
            formulaire_stocker_erreurs('auth:inscription', $old, $errors);
            Flight::redirect('/inscription');
            return;
        }

        // Tout nouvel inscrit reçoit le rôle le plus faible
        $roleId = $this->repo->idRole('Utilisateur');
        if ($roleId === null) {
            throw new RuntimeException('Rôle Utilisateur manquant dans la base.');
        }

        try {
            $utilisateurId = $this->repo->creer(
                $old['nom_utilisateur'],
                $old['email'],
                password_hash($mdp, PASSWORD_BCRYPT),
                $roleId
            );
        } catch (ConflitEmailException $e) {
            // Deux inscriptions simultanées avec le même e-mail : la base refuse (UNIQUE)
            formulaire_stocker_erreurs('auth:inscription', $old, ['email' => 'Cette adresse e-mail est déjà utilisée.']);
            Flight::redirect('/inscription');
            return;
        }

        $this->envoyerVerification($utilisateurId, $old['email']);
        $_SESSION['flash'] = 'Compte créé. Consultez la boîte de démonstration pour vérifier votre adresse avant de vous connecter.';
        Flight::redirect('/connexion');
    }

    private function valider(array $d, string $mdp, string $confirmation): array
    {
        $errors = [];

        if (mb_strlen($d['nom_utilisateur']) < 2 || mb_strlen($d['nom_utilisateur']) > 50) {
            $errors['nom_utilisateur'] = 'Le nom doit faire entre 2 et 50 caractères.';
        }

        if ($d['email'] === '' || mb_strlen($d['email']) > 150
            || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresse e-mail invalide.';
        } elseif ($this->repo->emailExiste($d['email'])) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        // strlen compte les octets : bcrypt ignore tout ce qui dépasse 72 octets
        if (mb_strlen($mdp) < 8) {
            $errors['mot_de_passe'] = '8 caractères minimum.';
        } elseif (strlen($mdp) > 72) {
            $errors['mot_de_passe'] = 'Mot de passe trop long (72 octets maximum).';
        }

        if ($confirmation === '' || !hash_equals($mdp, $confirmation)) {
            $errors['confirmation'] = 'Les deux mots de passe sont différents.';
        }

        return $errors;
    }

    private function afficherInscription(array $old, array $errors): void
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
        }
        Flight::render('auth/inscription', [
            'old'    => $old,
            'errors' => $errors,
            'csrf'   => $_SESSION['csrf'],
            'base'   => rtrim(Flight::request()->base, '/'),
        ]);
    }

        // GET /connexion
    public function formulaireConnexion(): void
    {
        [$old, $errors] = formulaire_recuperer('auth:connexion', ['email' => '']);
        $this->afficherConnexion($old['email'], $errors);
    }

    // POST /connexion
    public function connecter(): void
    {
        $data = Flight::request()->data;
        $csrf = $this->chaine($data->csrf ?? '');

        $sessionCsrf = (string) ($_SESSION['csrf'] ?? '');
        if ($sessionCsrf === '' || !hash_equals($sessionCsrf, $csrf)) {
            Autorisation::refuser('Requête invalide. Rechargez le formulaire.');
        }

        $email = mb_strtolower(trim($this->chaine($data->email ?? '')));
        $mdp   = $this->chaine($data->mot_de_passe ?? '');

        $errors = [];
        if ($email === '' || mb_strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresse e-mail invalide.';
        }
        if ($mdp === '') {
            $errors['mot_de_passe'] = 'E-mail ou mot de passe incorrect.';
        }
        if ($errors) {
            JournalActions::enregistrer('connexion_echouee', 'authentification');
            formulaire_stocker_erreurs('auth:connexion', ['email' => $email], $errors);
            Flight::redirect('/connexion');
            return;
        }

        $utilisateur = $this->repo->trouverParEmail($email);

        // On vérifie TOUJOURS un hash, même si l'e-mail est inconnu :
        // le temps de réponse ne révèle pas si le compte existe.
        $hash = $utilisateur['mot_de_passe_hash'] ?? self::FAUX_HASH;
        $ok   = password_verify($mdp, $hash);

        if ($utilisateur === null || !$ok) {
            JournalActions::enregistrer('connexion_echouee', 'authentification');
            formulaire_stocker_erreurs('auth:connexion', ['email' => $email], ['mot_de_passe' => 'E-mail ou mot de passe incorrect.']);
            Flight::redirect('/connexion');
            return;
        }

        if (empty($utilisateur['email_verifie_le'])) {
            session_regenerate_id(true);
            $_SESSION['utilisateur'] = ['id' => (int) $utilisateur['id'], 'nom' => $utilisateur['nom_utilisateur'], 'role' => $utilisateur['role'], 'email_verifie' => false];
            $_SESSION['flash'] = 'Vérifiez votre adresse e-mail avant d’utiliser l’application.';
            Flight::redirect('/email-verification');
            return;
        }

        // Nouvel identifiant de session : empêche la fixation de session
        session_regenerate_id(true);

        $_SESSION['utilisateur'] = [
            'id'  => (int) $utilisateur['id'],
            'nom' => $utilisateur['nom_utilisateur'],
            'role' => $utilisateur['role'],
            'email_verifie' => true,
        ];
        $preferences = $this->repo->preference((int) $utilisateur['id']);
        $_SESSION['langue'] = $preferences['langue'];
        $_SESSION['notifications'] = (int) $preferences['notifications'];

        JournalActions::enregistrer('connexion_reussie', 'utilisateur', (int) $utilisateur['id']);

        $_SESSION['flash'] = 'Bienvenue ' . $utilisateur['nom_utilisateur'] . '.';
        Flight::redirect('/clients');
    }

    private function afficherConnexion(string $email, array $errors): void
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
        }
        Flight::render('auth/connexion', [
            'email'  => $email,
            'errors' => $errors,
            'csrf'   => $_SESSION['csrf'],
            'base'   => rtrim(Flight::request()->base, '/'),
        ]);
    }

    private function chaine($valeur): string
    {
        return is_scalar($valeur) ? (string) $valeur : '';
    }

    private function envoyerVerification(int $utilisateurId, string $email): void
    {
        $jeton = bin2hex(random_bytes(32));
        $this->repo->enregistrerJeton('jeton_verification_email', $utilisateurId, hash('sha256', $jeton), date('Y-m-d H:i:s', time() + 86400), $email);
        EmailSimule::envoyer($email, 'Vérifiez votre adresse e-mail', $this->base() . '/email-verification/' . $jeton);
    }

    private function base(): string
    {
        return rtrim((string) Flight::request()->base, '/');
    }

        // POST /deconnexion
    public function deconnecter(): void
    {
        $data = Flight::request()->data;

        $sessionCsrf = (string) ($_SESSION['csrf'] ?? '');
        $csrf = $this->chaine($data->csrf ?? '');
        if ($sessionCsrf === '' || !hash_equals($sessionCsrf, $csrf)) {
            Autorisation::refuser('Requête invalide. Rechargez le formulaire.');
        }

        // 1. Vider les données de session
        $_SESSION = [];

        // 2. Supprimer le cookie de session du navigateur
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $p['path'],
                'domain'   => $p['domain'],
                'secure'   => $p['secure'],
                'httponly' => $p['httponly'],
                'samesite' => $p['samesite'] ?: 'Lax',
            ]);
        }

        // 3. Détruire la session côté serveur
        session_destroy();

        // 4. Nouvelle session vide, juste pour afficher le message
        session_start();
        session_regenerate_id(true);
        $_SESSION['flash'] = 'Vous êtes déconnecté.';

        Flight::redirect('/connexion');
    }
}
