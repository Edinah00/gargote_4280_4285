<?php
function e($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

function liste_get(string $nom): string
{
    $valeur = Flight::request()->query->$nom ?? '';
    return is_scalar($valeur) ? trim((string) $valeur) : '';
}

function liste_texte(string $nom, int $maximum = 100): string
{
    $valeur = liste_get($nom);
    return mb_substr($valeur, 0, $maximum, 'UTF-8');
}

function liste_entier(string $nom): ?int
{
    $valeur = liste_get($nom);
    if ($valeur === '' || !preg_match('/^[0-9]+$/', $valeur)) {
        return null;
    }
    $entier = filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $entier === false ? null : $entier;
}

function liste_date(string $nom): string
{
    $valeur = liste_get($nom);
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $valeur, $m)
        || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
        return '';
    }
    return $valeur;
}

function liste_choix(string $nom, array $choix, string $defaut = ''): string
{
    $valeur = liste_get($nom);
    return in_array($valeur, $choix, true) ? $valeur : $defaut;
}

/** Retourne un attribut href déjà échappé et conserve les critères validés. */
function liste_url(string $base, string $chemin, array $parametres = []): string
{
    $parametres = array_filter($parametres, static fn($v) => $v !== null && $v !== '');
    $url = rtrim($base, '/') . $chemin;
    if ($parametres) {
        $url .= '?' . http_build_query($parametres, '', '&', PHP_QUERY_RFC3986);
    }
    return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
}

function liste_url_page(string $base, string $chemin, array $criteres, int $page): string
{
    $criteres['page'] = $page;
    return liste_url($base, $chemin, $criteres);
}

function liste_url_tri(string $base, string $chemin, array $criteres, string $colonne, string $tri, string $ordre): string
{
    $criteres['ordre'] = ($tri === $colonne && $ordre === 'asc') ? 'desc' : 'asc';
    $criteres['tri'] = $colonne;
    unset($criteres['page']);
    return liste_url($base, $chemin, $criteres);
}

function liste_like(string $valeur): string
{
    return '%' . strtr($valeur, ['\\' => '\\\\', '%' => '\\%', '_' => '\\_']) . '%';
}

function tr(string $cle): string
{
    $langue = (string) ($_SESSION['langue'] ?? 'fr');
    $traductions = [
        'nav.clients' => 'Mpanjifa', 'nav.orders' => 'Baiko', 'nav.foods' => 'Sakafo',
        'nav.dashboard' => 'Tabilao', 'nav.manage_foods' => 'Fitantanana sakafo',
        'nav.users' => 'Mpampiasa', 'nav.journal' => 'Tantara', 'nav.profile' => 'Kaonty',
        'nav.preferences' => 'Safidy', 'nav.logout' => 'Hivoaka', 'nav.login' => 'Hiditra',
        'nav.register' => 'Hisoratra anarana', 'page.preferences' => 'Safidy',
        'page.dashboard' => 'Tabilao',
    ];
    if ($langue === 'mg') return $traductions[$cle] ?? $cle;
    $francais = [
        'nav.clients' => 'Clients', 'nav.orders' => 'Commandes', 'nav.foods' => 'Voir les plats',
        'nav.dashboard' => 'Tableau de bord', 'nav.manage_foods' => 'Gérer les plats',
        'nav.users' => 'Utilisateurs', 'nav.journal' => 'Journal', 'nav.profile' => 'Mon profil',
        'nav.preferences' => 'Préférences', 'nav.logout' => 'Se déconnecter',
        'nav.login' => 'Se connecter', 'nav.register' => 'S’inscrire',
        'page.preferences' => 'Préférences', 'page.dashboard' => 'Tableau de bord',
    ];
    return $francais[$cle] ?? $cle;
}

function formulaire_stocker_erreurs(string $cle, array $old, array $errors): void
{
    $_SESSION['_formulaires'][$cle] = ['old' => $old, 'errors' => $errors];
}

function formulaire_recuperer(string $cle, array $oldDefaut, array $errorsDefaut = []): array
{
    $etat = $_SESSION['_formulaires'][$cle] ?? null;
    unset($_SESSION['_formulaires'][$cle]);
    return [
        is_array($etat['old'] ?? null) ? array_replace($oldDefaut, $etat['old']) : $oldDefaut,
        is_array($etat['errors'] ?? null) ? $etat['errors'] : $errorsDefaut,
    ];
}
