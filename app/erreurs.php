<?php

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
if (class_exists('Flight')) {
    Flight::set('flight.handle_errors', false);
}

function journaliserErreur(Throwable|string $erreur): void
{
    $dossier = dirname(__DIR__) . '/var/log';
    if (!is_dir($dossier)) {
        @mkdir($dossier, 0770, true);
    }
    $fichierJournal = is_dir($dossier) && is_writable($dossier)
        ? $dossier . '/application.log'
        : sys_get_temp_dir() . '/gargote-application.log';
    ini_set('error_log', $fichierJournal);
    $message = $erreur instanceof Throwable
        ? get_class($erreur) . ': ' . $erreur->getMessage() . ' dans ' . $erreur->getFile() . ':' . $erreur->getLine()
        : $erreur;
    error_log('[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL, 3, $fichierJournal);
}

function afficherErreurInterne(): void
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    ob_start();
    if (!headers_sent()) {
        http_response_code(500);
        if (class_exists('Flight')) {
            Flight::response()->clear()->status(500);
            Flight::render('erreurs/500', ['base' => rtrim((string) Flight::request()->base, '/')]);
            Flight::response()->write(ob_get_clean())->send();
            return;
        }
        header('Content-Type: text/html; charset=UTF-8');
    }
    echo '<!DOCTYPE html><html lang="fr"><meta charset="UTF-8"><title>Erreur</title><body><h1>Une erreur est survenue</h1><p>Veuillez réessayer plus tard.</p><a href="/">Accueil</a></body></html>';
}

set_error_handler(static function (int $niveau, string $message, string $fichier, int $ligne): bool {
    if (!(error_reporting() & $niveau)) {
        return false;
    }
    throw new ErrorException($message, 0, $niveau, $fichier, $ligne);
});

set_exception_handler(static function (Throwable $erreur): void {
    journaliserErreur($erreur);
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION['erreur'] = 'Une erreur est survenue. Veuillez réessayer plus tard.';
    }
    afficherErreurInterne();
});

register_shutdown_function(static function (): void {
    $erreur = error_get_last();
    if ($erreur && in_array($erreur['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        journaliserErreur($erreur['message'] . ' dans ' . $erreur['file'] . ':' . $erreur['line']);
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['erreur'] = 'Une erreur est survenue. Veuillez réessayer plus tard.';
        }
        afficherErreurInterne();
    }
});

// Remplace la page 404 par défaut de Flight
Flight::map('notFound', function () {
    Flight::response()->status(404);

    Flight::render('erreurs/404', [
        'base' => rtrim(Flight::request()->base, '/'),
    ]);
});
