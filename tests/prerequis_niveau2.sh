#!/usr/bin/env bash
set +H
set -Eeuo pipefail

RACINE="$(cd "$(dirname "$0")/.." && pwd)"
cd "$RACINE"

# ATTENTION : ./script_creation.sh supprime et recrée la base locale.
echo "Réinitialisation de la base avec ./script_creation.sh (les données locales sont effacées)."
./script_creation.sh

ECHECS=0
PASSAGES=0
TMP="$(mktemp -d /tmp/gargote-prerequis-niveau2.XXXXXX)"
PID_SERVEUR=""
CORPS="$TMP/reponse.html"
ENTETES="$TMP/entetes.txt"
BASE_URL=""

nettoyer() {
    if [[ -n "$PID_SERVEUR" ]]; then
        kill "$PID_SERVEUR" 2>/dev/null || true
        wait "$PID_SERVEUR" 2>/dev/null || true
    fi
    rm -rf "$TMP"
}
trap nettoyer EXIT

passer() {
    local cas="$1" attendu="$2" constate="$3"
    if [[ "$attendu" == "$constate" ]]; then
        printf 'PASS | %s | attendu=%s | constaté=%s\n' "$cas" "$attendu" "$constate"
        PASSAGES=$((PASSAGES + 1))
    else
        printf 'FAIL | %s | attendu=%s | constaté=%s\n' "$cas" "$attendu" "$constate"
        ECHECS=$((ECHECS + 1))
    fi
}

valider() {
    local cas="$1" ok="$2" attendu="$3" constate="$4"
    if [[ "$ok" == true ]]; then
        printf 'PASS | %s | attendu=%s | constaté=%s\n' "$cas" "$attendu" "$constate"
        PASSAGES=$((PASSAGES + 1))
    else
        printf 'FAIL | %s | attendu=%s | constaté=%s\n' "$cas" "$attendu" "$constate"
        ECHECS=$((ECHECS + 1))
    fi
}

dbq() { sqlite3 -batch -noheader database/gargote.db "$1"; }

LINT_OK=true
while IFS= read -r -d '' fichier; do
    if ! php -l "$fichier" >/dev/null 2>&1; then
        printf 'FAIL | php -l %s | attendu=syntaxe valide | constaté=erreur\n' "$fichier"
        LINT_OK=false
        ECHECS=$((ECHECS + 1))
    fi
done < <(find app public database tests -type f -name '*.php' -print0)
valider "php -l sur app/public/database/tests" "$LINT_OK" "tous les fichiers PHP valides" "aucune erreur de syntaxe"

FK_INITIAL="$(dbq 'PRAGMA foreign_key_check;')"
valider "foreign_key_check après création" "$([[ -z "$FK_INITIAL" ]] && echo true || echo false)" "aucune ligne" "${FK_INITIAL:-vide}"
TABLES="$(dbq "SELECT group_concat(name, ', ') FROM (SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name);")"
printf 'TABLES | %s\n' "$TABLES"

PORT="$(php -r '$s = stream_socket_server("tcp://127.0.0.1:0", $errno, $errstr); if (!$s) { fwrite(STDERR, $errstr); exit(1); } $adresse = stream_socket_get_name($s, false); echo substr(strrchr($adresse, ":"), 1); fclose($s);')"
BASE_URL="http://127.0.0.1:$PORT"
php -S "127.0.0.1:$PORT" -t "$RACINE/public" "$RACINE/public/index.php" >"$TMP/serveur.log" 2>&1 &
PID_SERVEUR=$!
PRET=false
for _ in $(seq 1 50); do
    if curl -fsS "$BASE_URL/connexion" -o /dev/null 2>/dev/null; then PRET=true; break; fi
    sleep 0.1
done
if [[ "$PRET" != true ]]; then
    valider "serveur HTTP temporaire" false "disponible sur un port libre" "indisponible"
    cat "$TMP/serveur.log"
    exit 1
fi
valider "serveur HTTP temporaire" true "disponible sur un port libre" "$BASE_URL"

code_get() {
    local cookie="$1" chemin="$2"
    curl -sS -b "$cookie" -c "$cookie" -o "$CORPS" -D "$ENTETES" -w '%{http_code}' "$BASE_URL$chemin"
}

code_post() {
    local cookie="$1" chemin="$2"
    shift 2
    curl -sS -b "$cookie" -c "$cookie" -o "$CORPS" -D "$ENTETES" -w '%{http_code}' -X POST "$BASE_URL$chemin" "$@"
}

csrf_du_corps() {
    grep -oE 'name="csrf"[[:space:]]+value="[^"]*"' "$CORPS" | head -n 1 | cut -d '"' -f 4 || true
}
jeton_commande_du_corps() {
    grep -oE 'name="jeton_commande"[[:space:]]+value="[^"]*"' "$CORPS" | head -n 1 | cut -d '"' -f 4 || true
}

connecter() {
    local email="$1" mot_de_passe="$2" cookie="$3" role="$4"
    : > "$cookie"
    code_get "$cookie" /connexion >/dev/null
    local csrf connexion
    csrf="$(csrf_du_corps)"
    connexion="$(code_post "$cookie" /connexion --data-urlencode "email=$email" --data-urlencode "mot_de_passe=$mot_de_passe" --data-urlencode "csrf=$csrf")"
    passer "connexion $role" 303 "$connexion"
}

COOKIE_VISITEUR="$TMP/visiteur.cookies"
: > "$COOKIE_VISITEUR"
COOKIE_RIVO="$TMP/rivo.cookies"
COOKIE_GEST="$TMP/gestionnaire.cookies"
COOKIE_ADMIN="$TMP/administrateur.cookies"
connecter rivo@gargote.mg 'User123!' "$COOKIE_RIVO" Rivo
connecter gest@gargote.mg 'Gest123!' "$COOKIE_GEST" Gestionnaire
connecter admin@gargote.mg 'Admin123!' "$COOKIE_ADMIN" Administrateur

RIVO_ID="$(dbq "SELECT id FROM utilisateur WHERE email='rivo@gargote.mg';")"
GEST_ID="$(dbq "SELECT id FROM utilisateur WHERE email='gest@gargote.mg';")"
CLIENT_ACTIF="$(dbq 'SELECT id FROM client WHERE id=1 AND supprime_le IS NULL;')"
PRODUIT_1="$(dbq 'SELECT id FROM produit WHERE id=1 AND supprime_le IS NULL;')"
PRODUIT_11="$(dbq 'SELECT id FROM produit WHERE id=11 AND supprime_le IS NULL;')"
CLIENT_SUPPRIME="$(dbq 'SELECT id FROM client WHERE supprime_le IS NOT NULL ORDER BY id LIMIT 1;')"
PRODUIT_SUPPRIME="$(dbq 'SELECT id FROM produit WHERE supprime_le IS NOT NULL ORDER BY id LIMIT 1;')"
PRODUIT_INDISPONIBLE="$(dbq 'SELECT id FROM produit WHERE disponible=0 AND supprime_le IS NULL ORDER BY id LIMIT 1;')"
COMMANDE_AUTRUI="$(dbq "SELECT id FROM commande WHERE utilisateur_id <> $RIVO_ID ORDER BY id LIMIT 1;")"
COMMANDE_AUTRUI_ANNULEE="$(dbq "SELECT id FROM commande WHERE utilisateur_id <> $RIVO_ID AND statut='annulee' ORDER BY id LIMIT 1;")"
CLIENT_AUTRUI_ANNULEE="$(dbq "SELECT cl.nom FROM commande co JOIN client cl ON cl.id=co.client_id WHERE co.id=$COMMANDE_AUTRUI_ANNULEE;")"

matrice() {
    local role="$1" jar="$2" chemin="$3" attendu="$4" constate
    constate="$(code_get "$jar" "$chemin")"
    passer "droits $role GET $chemin" "$attendu" "$constate"
}

declare -a ROLES=(visiteur rivo gestionnaire administrateur)
declare -a COOKIES=("$COOKIE_VISITEUR" "$COOKIE_RIVO" "$COOKIE_GEST" "$COOKIE_ADMIN")
declare -a CHEMINS=(
    '/clients' '/clients/nouveau' '/clients/1/supprimer' '/clients/supprimes'
    '/produits/nouveau' '/produits/supprimes' '/commandes/nouveau'
    '/tableau-de-bord' '/utilisateurs' '/clients/999' "/commandes/$COMMANDE_AUTRUI"
)
declare -a ATTENDUS=(
    '303,200,200,200' '303,200,200,403' '303,403,200,403' '303,403,403,200'
    '303,403,200,403' '303,403,403,200' '303,200,200,403'
    '303,403,200,200' '303,403,403,200' '303,404,404,404' '303,403,200,200'
)
for i in "${!CHEMINS[@]}"; do
    IFS=',' read -r -a codes <<< "${ATTENDUS[$i]}"
    for j in "${!ROLES[@]}"; do
        matrice "${ROLES[$j]}" "${COOKIES[$j]}" "${CHEMINS[$i]}" "${codes[$j]}"
    done
done

code="$(code_post "$COOKIE_RIVO" /clients --data-urlencode 'nom=Test CSRF')"; passer 'CSRF POST /clients' 403 "$code"
code="$(code_post "$COOKIE_GEST" /produits --data-urlencode 'nom=Test CSRF')"; passer 'CSRF POST /produits' 403 "$code"
code="$(code_post "$COOKIE_GEST" /commandes --data-urlencode 'client_id=1')"; passer 'CSRF POST /commandes' 403 "$code"
code="$(code_post "$COOKIE_GEST" "/commandes/$COMMANDE_AUTRUI/statut" --data-urlencode 'statut=servie')"; passer 'CSRF POST changement de statut' 403 "$code"
code="$(code_post "$COOKIE_RIVO" /profil --data-urlencode 'email=rivo@example.test')"; passer 'CSRF POST /profil' 403 "$code"
code="$(code_post "$COOKIE_RIVO" /deconnexion)"; passer 'CSRF POST /deconnexion' 403 "$code"

formulaire_commande() {
    local code
    code="$(code_get "$COOKIE_GEST" /commandes/nouveau)"
    FORM_CSRF="$(csrf_du_corps)"
    FORM_JETON="$(jeton_commande_du_corps)"
    [[ "$code" == 200 && -n "$FORM_CSRF" && -n "$FORM_JETON" ]]
}

nombre_commandes() { dbq 'SELECT COUNT(*) FROM commande;'; }

tentative_commande_invalide() {
    local cas="$1" client="$2" produit="$3" quantite="$4" avant apres code
    avant="$(nombre_commandes)"
    if ! formulaire_commande; then
        valider "$cas" false 'aucune commande créée' 'formulaire ou jeton manquant'
        return
    fi
    local -a donnees=(--data-urlencode "csrf=$FORM_CSRF" --data-urlencode "jeton_commande=$FORM_JETON" --data-urlencode "client_id=$client")
    if [[ -n "$produit" ]]; then donnees+=(--data-urlencode "quantites[$produit]=$quantite"); fi
    code="$(code_post "$COOKIE_GEST" /commandes "${donnees[@]}")"
    apres="$(nombre_commandes)"
    valider "$cas" "$([[ "$avant" == "$apres" ]] && echo true || echo false)" 'aucune commande créée' "HTTP $code; commandes $avant->$apres"
}
