<?php

// Remplace la page 404 par défaut de Flight
Flight::map('notFound', function () {
    Flight::response()->status(404);

    Flight::render('erreurs/404', [
        'base' => rtrim(Flight::request()->base, '/'),
    ]);
});