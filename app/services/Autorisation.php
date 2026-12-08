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
            ['*',    '#^/$#',                          null],
            ['*',    '#^/(connexion|inscription)$#',   null],
            ['*',    '#^/(mot-de-passe-oublie|reinitialiser(/.*)?)$#', null],

            // tout connecté
            ['*',    '#^/(deconnexion|profil)$#',      []],

            // clients
            ['GET',  '#^/clients(/\d+)?$#',            [$U, $G, $A]],
            ['*',    '#^/clients/\d+/supprimer$#',     [$G]],
            ['*',    '#^/clients(/.*)?$#',             [$U, $G]],

            // produits et catégories
            ['GET',  '#^/(produits|categories)(/\d+)?$#', [$U, $G, $A]],
            ['*',    '#^/(produits|categories)(/.*)?$#',  [$G]],

            // commandes
            ['GET',  '#^/commandes(/\d+)?$#',          [$U, $G, $A]],
            ['*',    '#^/commandes/\d+/(supprimer|annuler)$#', [$G]],
            ['*',    '#^/commandes(/.*)?$#',           [$U, $G]],

            // tableau de bord, corbeille, journal
            ['GET',  '#^/tableau-de-bord$#',           [$G, $A]],
            ['*',    '#^/corbeille(/.*)?$#',           [$G, $A]],
            ['*',    '#^/journal$#',                   [$A]],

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
        $user = self::utilisateur();

        // déjà connecté : pas de connexion ni d'inscription
        if ($user && preg_match('#^/(connexion|inscription)$#', $chemin)) {
            Flight::redirect('/');
            exit;
        }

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

        if ($roles !== [] && !in_array($user['role'] ?? '', $roles, true)) {
            Flight::halt(403, 'Accès refusé');
        }
    }
}