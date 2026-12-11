<?php
require_once __DIR__ . '/../repositories/UtilisateurRepository.php';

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
        $this->afficherInscription(['nom_utilisateur' => '', 'email' => ''], []);
    }

    // POST /inscription
    public function inscrire(): void
    {
        $data = Flight::request()->data;
        $csrf = $this->chaine($data->csrf ?? '');

        $sessionCsrf = (string) ($_SESSION['csrf'] ?? '');
        if ($sessionCsrf === '' || !hash_equals($sessionCsrf, $csrf)) {
            Flight::halt(403, 'Requête invalide');
        }

        $old = [
            'nom_utilisateur' => trim($this->chaine($data->nom_utilisateur ?? '')),
            'email'           => mb_strtolower(trim($this->chaine($data->email ?? ''))),
        ];
        $mdp          = $this->chaine($data->mot_de_passe ?? '');
        $confirmation = $this->chaine($data->confirmation ?? '');

        $errors = $this->valider($old, $mdp, $confirmation);
        if ($errors) {
            $this->afficherInscription($old, $errors);
            return;
        }

        // Tout nouvel inscrit reçoit le rôle le plus faible
        $roleId = $this->repo->idRole('Utilisateur');
        if ($roleId === null) {
            Flight::halt(500, 'Configuration invalide');
        }

        try {
            $this->repo->creer(
                $old['nom_utilisateur'],
                $old['email'],
                password_hash($mdp, PASSWORD_BCRYPT),
                $roleId
            );
        } catch (PDOException $e) {
            // Deux inscriptions simultanées avec le même e-mail : la base refuse (UNIQUE)
            $this->afficherInscription($old, ['email' => 'Cette adresse e-mail est déjà utilisée.']);
            return;
        }

        $_SESSION['flash'] = 'Compte créé. Vous pouvez vous connecter.';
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
        $this->afficherConnexion('', []);
    }

    // POST /connexion
    public function connecter(): void
    {
        $data = Flight::request()->data;
        $csrf = $this->chaine($data->csrf ?? '');

        $sessionCsrf = (string) ($_SESSION['csrf'] ?? '');
        if ($sessionCsrf === '' || !hash_equals($sessionCsrf, $csrf)) {
            Flight::halt(403, 'Requête invalide');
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
            $this->afficherConnexion($email, $errors);
            return;
        }

        $utilisateur = $this->repo->trouverParEmail($email);

        // On vérifie TOUJOURS un hash, même si l'e-mail est inconnu :
        // le temps de réponse ne révèle pas si le compte existe.
        $hash = $utilisateur['mot_de_passe_hash'] ?? self::FAUX_HASH;
        $ok   = password_verify($mdp, $hash);

        if ($utilisateur === null || !$ok) {
            $this->afficherConnexion($email, ['mot_de_passe' => 'E-mail ou mot de passe incorrect.']);
            return;
        }

        // Nouvel identifiant de session : empêche la fixation de session
        session_regenerate_id(true);

        $_SESSION['utilisateur'] = [
            'id'  => (int) $utilisateur['id'],
            'nom' => $utilisateur['nom_utilisateur'],
            'role' => $utilisateur['role'],
        ];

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

        // POST /deconnexion
    public function deconnecter(): void
    {
        $data = Flight::request()->data;

        $sessionCsrf = (string) ($_SESSION['csrf'] ?? '');
        $csrf = $this->chaine($data->csrf ?? '');
        if ($sessionCsrf === '' || !hash_equals($sessionCsrf, $csrf)) {
            Flight::halt(403, 'Requête invalide');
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
