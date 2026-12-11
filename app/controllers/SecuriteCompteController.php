<?php
require_once __DIR__ . '/../repositories/UtilisateurRepository.php';
require_once __DIR__ . '/../services/EmailSimule.php';
require_once __DIR__ . '/../services/JournalActions.php';

class SecuriteCompteController
{
    private UtilisateurRepository $repo;

    public function __construct()
    {
        $this->repo = new UtilisateurRepository();
    }

    public function formulaireOubli(): void
    {
        Flight::render('auth/mot-de-passe-oublie', ['base' => $this->base(), 'csrf' => $this->csrf()]);
    }

    public function demanderReinitialisation(): void
    {
        $data = Flight::request()->data;
        $this->verifierCsrf($data->csrf ?? '');
        $email = is_scalar($data->email ?? null) ? mb_strtolower(trim((string) $data->email)) : '';
        if (filter_var($email, FILTER_VALIDATE_EMAIL) && mb_strlen($email) <= 150) {
            $autorisee = $this->repo->autoriserReinitialisation($email);
            $utilisateur = $this->repo->trouverParEmail($email);
            if ($autorisee && $utilisateur) {
                $jeton = bin2hex(random_bytes(32));
                $this->repo->enregistrerJeton('jeton_reinitialisation', (int) $utilisateur['id'], hash('sha256', $jeton), date('Y-m-d H:i:s', time() + 3600));
                EmailSimule::envoyer($email, 'Réinitialisation du mot de passe', $this->base() . '/reinitialiser/' . $jeton);
            }
        }
        $_SESSION['flash'] = 'Si cette adresse correspond à un compte, un lien de réinitialisation a été préparé.';
        Flight::redirect('/mot-de-passe-oublie');
    }

    public function formulaireReinitialisation(string $jeton): void
    {
        $ligne = $this->jetonValide('jeton_reinitialisation', $jeton);
        if (!$ligne) {
            $_SESSION['erreur'] = 'Ce lien est invalide ou a expiré. Demandez-en un nouveau.';
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }
        Flight::render('auth/reinitialiser-mot-de-passe', ['base' => $this->base(), 'csrf' => $this->csrf(), 'jeton' => $jeton]);
    }

    public function reinitialiser(string $jeton): void
    {
        $data = Flight::request()->data;
        $this->verifierCsrf($data->csrf ?? '');
        $motDePasse = is_scalar($data->mot_de_passe ?? null) ? (string) $data->mot_de_passe : '';
        $confirmation = is_scalar($data->confirmation ?? null) ? (string) $data->confirmation : '';
        if (mb_strlen($motDePasse) < 8 || strlen($motDePasse) > 72 || !hash_equals($motDePasse, $confirmation)) {
            $_SESSION['erreur'] = 'Saisissez un mot de passe de 8 caractères minimum et confirmez-le.';
            Flight::redirect('/reinitialiser/' . rawurlencode($jeton));
            return;
        }
        $pdo = Flight::db();
        $pdo->beginTransaction();
        try {
            $ligne = $this->jetonValide('jeton_reinitialisation', $jeton);
            if (!$ligne) {
                $pdo->rollBack();
                $_SESSION['erreur'] = 'Ce lien est invalide ou a expiré. Demandez-en un nouveau.';
                Flight::redirect('/mot-de-passe-oublie');
                return;
            }
            $utiliser = $pdo->prepare("UPDATE jeton_reinitialisation SET utilise_le = :date_utilisation WHERE id = :id AND utilise_le IS NULL AND expire_le > :date_limite");
            $date = date('Y-m-d H:i:s');
            $utiliser->execute([':date_utilisation' => $date, ':date_limite' => $date, ':id' => $ligne['id']]);
            if ($utiliser->rowCount() !== 1) {
                throw new RuntimeException('Jeton déjà utilisé.');
            }
            $pdo->prepare('UPDATE utilisateur SET mot_de_passe_hash = :hash WHERE id = :id')->execute([':hash' => password_hash($motDePasse, PASSWORD_DEFAULT), ':id' => $ligne['utilisateur_id']]);
            JournalActions::enregistrer('mot_de_passe_reinitialise', 'utilisateur', (int) $ligne['utilisateur_id'], [], (int) $ligne['utilisateur_id']);
            $pdo->commit();
            $_SESSION['flash'] = 'Mot de passe modifié. Vous pouvez vous connecter.';
            Flight::redirect('/connexion');
        } catch (RuntimeException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $_SESSION['erreur'] = 'Ce lien est invalide, expiré ou déjà utilisé. Demandez-en un nouveau.';
            Flight::redirect('/mot-de-passe-oublie');
            return;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }

    public function pageVerification(): void
    {
        Flight::render('auth/verifier-email', ['base' => $this->base(), 'csrf' => $this->csrf()]);
    }

    public function renvoyerVerification(): void
    {
        $data = Flight::request()->data;
        $this->verifierCsrf($data->csrf ?? '');
        $id = (int) ($_SESSION['utilisateur']['id'] ?? 0);
        $profil = $this->repo->trouverProfil($id);
        if ($profil && (empty($profil['email_verifie_le']) || !empty($profil['email_en_attente']))) {
            $email = $profil['email_en_attente'] ?: $profil['email'];
            if ($this->repo->demandesRecentes($id, 'jeton_verification_email') < 3) {
                $this->envoyerVerification($id, $email);
            }
        }
        $_SESSION['flash'] = 'Si un nouvel envoi est disponible, un lien a été préparé dans la boîte de démonstration.';
        Flight::redirect('/email-verification');
    }

    public function verifierEmail(string $jeton): void
    {
        $ligne = $this->jetonValide('jeton_verification_email', $jeton);
        if (!$ligne) {
            $_SESSION['erreur'] = 'Ce lien est invalide ou a expiré. Connectez-vous pour en demander un nouveau.';
            Flight::redirect('/connexion');
            return;
        }
        $pdo = Flight::db();
        $pdo->beginTransaction();
        try {
            $date = date('Y-m-d H:i:s');
            $utiliser = $pdo->prepare("UPDATE jeton_verification_email SET utilise_le = :date_utilisation WHERE id = :id AND utilise_le IS NULL AND expire_le > :date_limite");
            $utiliser->execute([':date_utilisation' => $date, ':date_limite' => $date, ':id' => $ligne['id']]);
            if ($utiliser->rowCount() !== 1) throw new RuntimeException('Jeton déjà utilisé.');
            $pdo->prepare('UPDATE utilisateur SET email = :email, email_verifie_le = :date, email_en_attente = NULL WHERE id = :id')
                ->execute([':email' => $ligne['email'], ':date' => $date, ':id' => $ligne['utilisateur_id']]);
            JournalActions::enregistrer('email_verifie', 'utilisateur', (int) $ligne['utilisateur_id'], [], (int) $ligne['utilisateur_id']);
            $pdo->commit();
            if ((int) ($_SESSION['utilisateur']['id'] ?? 0) === (int) $ligne['utilisateur_id']) $_SESSION['utilisateur']['email_verifie'] = true;
            $_SESSION['flash'] = 'Adresse e-mail vérifiée. Votre compte est activé.';
            Flight::redirect((int) ($_SESSION['utilisateur']['id'] ?? 0) === (int) $ligne['utilisateur_id'] ? '/clients' : '/connexion');
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $_SESSION['erreur'] = 'Cette adresse e-mail est déjà associée à un autre compte. Choisissez-en une autre.';
            Flight::redirect((int) ($_SESSION['utilisateur']['id'] ?? 0) === (int) $ligne['utilisateur_id'] ? '/profil/modifier' : '/connexion');
            return;
        } catch (RuntimeException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $_SESSION['erreur'] = 'Ce lien est invalide, expiré ou déjà utilisé.';
            Flight::redirect('/connexion');
            return;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }

    private function envoyerVerification(int $id, string $email): void
    {
        $jeton = bin2hex(random_bytes(32));
        $this->repo->enregistrerJeton('jeton_verification_email', $id, hash('sha256', $jeton), date('Y-m-d H:i:s', time() + 86400), $email);
        EmailSimule::envoyer($email, 'Vérifiez votre adresse e-mail', $this->base() . '/email-verification/' . $jeton);
    }

    private function jetonValide(string $table, string $jeton): ?array
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $jeton)) return null;
        return $this->repo->trouverJeton($table, hash('sha256', $jeton));
    }

    private function csrf(): string
    {
        if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf'];
    }

    private function verifierCsrf($token): void
    {
        $token = is_scalar($token) ? (string) $token : '';
        if (empty($_SESSION['csrf']) || !hash_equals((string) $_SESSION['csrf'], $token)) Autorisation::refuser('Requête invalide. Rechargez le formulaire.');
    }

    private function base(): string
    {
        return rtrim((string) Flight::request()->base, '/');
    }
}
