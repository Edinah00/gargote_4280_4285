<?php
require_once __DIR__ . '/../repositories/UtilisateurRepository.php';
require_once __DIR__ . '/../services/JournalActions.php';
require_once __DIR__ . '/../services/EmailSimule.php';

class UtilisateurAdminController
{
    private const PAR_PAGE = 10;
    private UtilisateurRepository $repo;

    public function __construct()
    {
        $this->repo = new UtilisateurRepository();
    }

    public function liste(): void
    {
        $total = $this->repo->compterComptes();
        $nbPages = max(1, (int) ceil($total / self::PAR_PAGE));
        $demande = filter_var(Flight::request()->query->page ?? 1, FILTER_VALIDATE_INT, [
            'options' => ['default' => 1, 'min_range' => 1],
        ]);
        $page = min((int) $demande, $nbPages);

        Flight::render('utilisateurs/liste', [
            'utilisateurs' => $this->repo->listeComptes($page, self::PAR_PAGE),
            'total' => $total,
            'page' => $page,
            'nbPages' => $nbPages,
            'base' => $this->base(),
        ]);
    }

    public function modifier(string $id): void
    {
        $compte = $this->trouverOu404((int) $id);
        $defaut = ['nom_utilisateur' => $compte['nom_utilisateur'], 'email' => $compte['email'], 'role_id' => (string) $compte['role_id']];
        [$old, $errors] = formulaire_recuperer('utilisateur:modifier:' . (int) $id, $defaut);
        $this->afficherFormulaire($old, $errors, (int) $id, $compte['email_en_attente'] ?? null);
    }

    public function enregistrer(string $id): void
    {
        $id = (int) $id;
        $compte = $this->trouverOu404($id);
        $data = Flight::request()->data;
        $token = is_scalar($data->csrf ?? null) ? (string) $data->csrf : '';
        if (empty($_SESSION['csrf']) || !hash_equals((string) $_SESSION['csrf'], $token)) {
            Autorisation::refuser('Requête invalide. Rechargez le formulaire.');
        }

        $old = [
            'nom_utilisateur' => is_scalar($data->nom_utilisateur ?? null) ? trim((string) $data->nom_utilisateur) : '',
            'email' => is_scalar($data->email ?? null) ? mb_strtolower(trim((string) $data->email)) : '',
            'role_id' => is_scalar($data->role_id ?? null) ? (string) $data->role_id : '',
        ];
        $errors = [];
        if (mb_strlen($old['nom_utilisateur']) < 2 || mb_strlen($old['nom_utilisateur']) > 50) {
            $errors['nom_utilisateur'] = 'Le nom doit contenir entre 2 et 50 caractères.';
        }
        if ($old['email'] === '' || mb_strlen($old['email']) > 150 || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresse e-mail invalide.';
        } elseif ($this->repo->emailUtiliseParAutre($old['email'], $id)) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }
        $roleId = filter_var($old['role_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $roles = $this->repo->listeRoles();
        $roleExiste = false;
        $nomRoleChoisi = '';
        foreach ($roles as $role) {
            if ((int) $role['id'] === $roleId) {
                $roleExiste = true;
                $nomRoleChoisi = (string) $role['nom'];
                break;
            }
        }
        if (!$roleExiste) {
            $errors['role_id'] = 'Choisissez un rôle valide.';
        }

        $adminId = (int) ($_SESSION['utilisateur']['id'] ?? 0);
        if (!$errors && $id === $adminId && $roleId !== (int) $compte['role_id']) {
            $errors['role_id'] = 'Vous ne pouvez pas modifier votre propre rôle.';
        }
        if (!$errors && mb_strtolower($compte['role']) === 'administrateur'
            && mb_strtolower($nomRoleChoisi) !== 'administrateur'
            && $this->repo->nombreAdministrateurs() <= 1) {
            $errors['role_id'] = 'Le dernier administrateur ne peut pas perdre ce rôle.';
        }

        if ($errors) {
            formulaire_stocker_erreurs('utilisateur:modifier:' . $id, $old, $errors);
            Flight::redirect('/utilisateurs/' . $id . '/modifier');
            return;
        }

        try {
            $this->repo->mettreAJourCompteAdmin($id, $old['nom_utilisateur'], $old['email'], (int) $roleId, $compte['email']);
        } catch (ConflitEmailException $e) {
            formulaire_stocker_erreurs('utilisateur:modifier:' . $id, $old, ['email' => 'Impossible d’enregistrer cette adresse e-mail.']);
            Flight::redirect('/utilisateurs/' . $id . '/modifier');
            return;
        }

        if ((int) $compte['role_id'] !== (int) $roleId) {
            JournalActions::enregistrer('role_modifie', 'utilisateur', $id, ['ancien' => $compte['role'], 'nouveau' => $nomRoleChoisi]);
        }
        if ($compte['email'] !== $old['email']) {
            $jeton = bin2hex(random_bytes(32));
            $this->repo->enregistrerJeton('jeton_verification_email', $id, hash('sha256', $jeton), date('Y-m-d H:i:s', time() + 86400), $old['email']);
            EmailSimule::envoyer($old['email'], 'Confirmez votre nouvelle adresse e-mail', $this->base() . '/email-verification/' . $jeton);
            JournalActions::enregistrer('email_changement_demande_admin', 'utilisateur', $id);
        }

        if ($id === $adminId) {
            $_SESSION['utilisateur']['nom'] = $old['nom_utilisateur'];
        }
        $_SESSION['flash'] = $compte['email'] !== $old['email']
            ? 'Compte modifié. L’adresse actuelle reste active jusqu’à la vérification de la nouvelle adresse.'
            : 'Compte utilisateur modifié.';
        Flight::redirect('/utilisateurs');
    }

    private function afficherFormulaire(array $old, array $errors, int $id, ?string $emailEnAttente = null): void
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        Flight::render('utilisateurs/modifier', [
            'old' => $old,
            'errors' => $errors,
            'roles' => $this->repo->listeRoles(),
            'csrf' => $_SESSION['csrf'],
            'id' => $id,
            'estCompteConnecte' => $id === (int) ($_SESSION['utilisateur']['id'] ?? 0),
            'emailEnAttente' => $emailEnAttente,
            'base' => $this->base(),
        ]);
    }

    private function trouverOu404(int $id): array
    {
        $compte = $this->repo->trouverCompte($id);
        if ($compte === null) {
            Flight::notFound();
            exit;
        }
        return $compte;
    }

    private function base(): string
    {
        return rtrim((string) Flight::request()->base, '/');
    }
}
