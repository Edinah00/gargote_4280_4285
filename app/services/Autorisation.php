<?php
class Autorisation
{
    private const U = 'utilisateur';
    private const G = 'gestionnaire';
    private const A = 'administrateur';

    // [méthode, motif du chemin, rôles] ; null = public ; [] = tout utilisateur connecté
    // la première règle qui correspond s'applique
    private static function regles(): array
    {
        $U = self::U; $G = self::G; $A = self::A;
        return [
            // public
            ['GET',  '#^/$#',                          null],
            ['*',    '#^/(connexion|inscription|mot-de-passe-oublie)$#', null],
            ['*',    '#^/reinitialiser/[a-f0-9]{64}$#', null],
            ['GET',  '#^/email-verification/[a-f0-9]{64}$#', null],

            // tout connecté
            ['*',    '#^/(deconnexion|profil|preferences|email-verification)$#', []],
            ['POST', '#^/email-verification/renvoyer$#', []],

            // clients : lecture pour tout compte, écriture U/G, suppression G
            ['GET',  '#^/clients/supprimes$#',                 [$A]],
            ['GET',  '#^/clients/\d+/supprimer-definitivement$#', [$A]],
            ['POST', '#^/clients/\d+/supprimer-definitivement$#', [$A]],
            ['POST', '#^/clients/\d+/restaurer$#', [$A]],
            ['GET',  '#^/clients(?:/\d+)?$#',          [$U, $G, $A]],
            ['GET',  '#^/clients/(?:nouveau|\d+/modifier)$#', [$U, $G]],
            ['POST', '#^/clients$#',                   [$U, $G]],
            ['POST', '#^/clients/\d+$#',               [$U, $G]],
            ['GET',  '#^/clients/\d+/supprimer$#',   [$G]],
            ['POST', '#^/clients/\d+/supprimer$#',   [$G]],

            // produits : lecture pour tout compte, écriture réservée au Gestionnaire
            ['GET',  '#^/produits/supprimes$#',                 [$A]],
            ['GET',  '#^/produits/\d+/supprimer-definitivement$#', [$A]],
            ['POST', '#^/produits/\d+/supprimer-definitivement$#', [$A]],
            ['POST', '#^/produits/\d+/restaurer$#', [$A]],
            ['GET',  '#^/produits/\d+/supprimer$#',             [$G]],
            ['POST', '#^/produits/\d+/supprimer$#',             [$G]],
            ['GET',  '#^/produits(?:/\d+)?$#',            [$U, $G, $A]],
            ['GET',  '#^/produits/nouveau$#',              [$G]],
            ['POST', '#^/produits$#',                      [$G]],
            ['GET',  '#^/produits/\d+/modifier$#',         [$G]],
            ['POST', '#^/produits/\d+$#',                  [$G]],

            // catégories
            ['GET',  '#^/categories(?:/\d+)?$#',           [$U, $G, $A]],
            ['*',    '#^/categories(/.*)?$#',              [$G]],

            // commandes : lecture selon le rôle, création et modification U/G.
            ['GET',  '#^/commandes$#',                         [$U, $G, $A]],
            ['GET',  '#^/commandes/\d+$#',                    [$U, $G, $A]],
            ['GET',  '#^/commandes/nouveau$#',                 [$U, $G]],
            ['POST', '#^/commandes$#',                         [$U, $G]],
            ['GET',  '#^/commandes/\d+/modifier$#',            [$U, $G]],
            ['POST', '#^/commandes/\d+$#',                    [$U, $G]],
            ['POST', '#^/commandes/\d+/statut$#',             [$U, $G]],

            // tableau de bord, corbeille, journal
            ['GET',  '#^/tableau-de-bord$#',           [$G, $A]],
            ['*',    '#^/corbeille(/.*)?$#',           [$G, $A]],
            ['*',    '#^/journal$#',                   [$A]],
            ['*',    '#^/admin/journal$#',             [$A]],

            // comptes
            ['*',    '#^/utilisateurs(/.*)?$#',        [$A]],
        ];
    }

    // adapter aux clés de session de AuthController
    public static function utilisateur(): ?array
    {
        return $_SESSION['utilisateur'] ?? null;
    }

    public static function verifier(): void
    {
        $req = Flight::request();
        $methode = strtoupper($req->method);
        $chemin = rtrim((string) parse_url($req->url, PHP_URL_PATH), '/') ?: '/';
        $base = rtrim((string) $req->base, '/');
        if ($base !== '' && strpos($chemin, $base) === 0) {
            $chemin = substr($chemin, strlen($base)) ?: '/';
        }
        $user = self::utilisateur();

        // route sans règle : connexion obligatoire
        $roles = [];
        foreach (self::regles() as [$m, $motif, $r]) {
            if (($m === '*' || $m === $methode) && preg_match($motif, $chemin)) {
                $roles = $r;
                break;
            }
        }

        if ($roles === null) {
            return;
        }

        if (!$user) {
            $_SESSION['flash'] = 'Veuillez vous connecter.';
            Flight::redirect('/connexion');
            exit;
        }

        $role = mb_strtolower(trim((string) ($user['role'] ?? '')));
        if ($roles !== [] && !in_array($role, $roles, true)) {
            self::refuser('Votre rôle ne permet pas d’effectuer cette action.');
        }

        $verifEmail = Flight::db()->prepare('SELECT email_verifie_le FROM utilisateur WHERE id = :id');
        $verifEmail->execute([':id' => (int) ($user['id'] ?? 0)]);
        $emailVerifie = (bool) $verifEmail->fetchColumn();
        $_SESSION['utilisateur']['email_verifie'] = $emailVerifie;
        $user['email_verifie'] = $emailVerifie;

        if (!$emailVerifie) {
            $routesAutorisees = preg_match('#^/(email-verification(?:/renvoyer)?|deconnexion)$#', $chemin)
                || ($methode === 'GET' && preg_match('#^/email-verification/[a-f0-9]{64}$#', $chemin));
            if (!$routesAutorisees) {
                $_SESSION['flash'] = 'Vérifiez votre adresse e-mail pour activer votre compte.';
                Flight::redirect('/email-verification');
                exit;
            }
        }
    }

    public static function refuser(string $message): void
    {
        $base = rtrim((string) Flight::request()->base, '/');
        $chemin = (string) parse_url(Flight::request()->url, PHP_URL_PATH);
        if ($base !== '' && strpos($chemin, $base) === 0) {
            $chemin = substr($chemin, strlen($base));
        }
        $retourCommandes = strpos($chemin, '/commandes') === 0;
        Flight::response()->status(403);
        http_response_code(403);
        Flight::render('erreurs/403', [
            'base' => $base,
            'message' => $message,
            'urlRetour' => $base . ($retourCommandes ? '/commandes' : '/produits'),
            'texteRetour' => $retourCommandes ? 'Retour aux commandes' : 'Retour aux produits',
        ]);
        exit;
    }

    public static function verifierDroitTransitionCommande(string $nouveauStatut): void
    {
        $role = mb_strtolower(trim((string) (self::utilisateur()['role'] ?? '')));
        if ($role === self::U && $nouveauStatut === 'servie') {
            return;
        }
        if ($role === self::G && in_array($nouveauStatut, ['servie', 'payee', 'annulee'], true)) {
            return;
        }
        self::refuser('Votre rôle ne permet pas cette transition de commande.');
    }
}
