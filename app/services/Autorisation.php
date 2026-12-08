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
            ['*',    '#^/(connexion|inscription)$#',   null],
            ['POST', '#^/(mot-de-passe-oublie|reinitialiser(/.*)?)$#', null],

            // tout connecté
            ['*',    '#^/(deconnexion|profil)$#',      []],

            // clients : lecture pour tout compte, écriture U/G, suppression G
            ['GET',  '#^/clients(?:/\d+)?$#',          [$U, $G, $A]],
            ['GET',  '#^/clients/(?:nouveau|\d+/modifier)$#', [$U, $G]],
            ['POST', '#^/clients$#',                   [$U, $G]],
            ['POST', '#^/clients/\d+$#',               [$U, $G]],
            ['*',    '#^/clients/\d+/supprimer$#',     [$G]],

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
            Flight::halt(403, 'Accès refusé');
        }
    }
}
