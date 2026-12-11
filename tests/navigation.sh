#!/usr/bin/env bash
set -euo pipefail

racine="$(cd "$(dirname "$0")/.." && pwd)"
port="${PORT_TEST_NAVIGATION:-$((19000 + $$ % 1000))}"
url="http://127.0.0.1:${port}"
routeur="$(mktemp /tmp/gargote-navigation-router.XXXXXX.php)"
serveur_log="$(mktemp /tmp/gargote-navigation-server.XXXXXX.log)"
reponse="$(mktemp /tmp/gargote-navigation-response.XXXXXX)"
pid=""
nettoyer() {
    if [[ -n "$pid" ]]; then kill "$pid" 2>/dev/null || true; fi
    rm -f "$routeur" "$serveur_log" "$reponse"
}
trap nettoyer EXIT

cat > "$routeur" <<PHP
<?php
\$racine = '$racine';
require \$racine . '/vendor/autoload.php';
Flight::set('flight.views.path', \$racine . '/app/views');
session_save_path(sys_get_temp_dir());
session_id('testnavigation');
session_start();
\$_SESSION['utilisateur'] = ['id' => 1, 'nom' => 'Test', 'role' => 'Utilisateur'];
Flight::route('GET /__test/403', static function () { Autorisation::refuser('Accès refusé.'); });
Flight::route('GET /__test/500', static function () { throw new RuntimeException('SELECT secret FROM /home/chemin-interne'); });
require \$racine . '/public/index.php';
PHP

php -S "127.0.0.1:${port}" -t "$racine/public" "$routeur" >"$serveur_log" 2>&1 &
pid=$!
pret=0
for _ in $(seq 1 40); do
    if curl -sS "$url/" -o /dev/null 2>/dev/null; then pret=1; break; fi
    sleep 0.1
done
if [[ "$pret" != 1 ]]; then
    echo "FAIL : serveur de test inaccessible"
    cat "$serveur_log"
    exit 1
fi

verifier_page() {
    local chemin="$1" attendu="$2"
    local code
    code="$(curl -sS -o "$reponse" -w '%{http_code}' "$url$chemin")"
    if [[ "$code" != "$attendu" ]]; then
        echo "FAIL $chemin : HTTP $code (attendu $attendu)"
        cat "$reponse"
        return 1
    fi
    if rg -ni 'Stack trace|/home/|PDOException|SELECT' "$reponse" >/dev/null; then
        echo "FAIL $chemin : détail technique visible"
        cat "$reponse"
        return 1
    fi
    echo "PASS $chemin : HTTP $code, aucune trace technique"
}

verifier_page /__test/403 403
verifier_page /adresse-inconnue-navigation 404
verifier_page /__test/500 500
