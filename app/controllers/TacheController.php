<?php
class TacheController {

  private static function repo() { return new TacheRepository(Flight::db()); }

  // retourne la tâche si elle appartient à l'utilisateur connecté
  private static function tacheAutorisee($id) {
    // TODO: $t = self::repo()->find($id) ; si null -> 404
    // TODO: si $t['user_id'] != Auth::user()['id'] -> 403
    // TODO: retourner $t
  }

  public static function accueil() {
    Flight::redirect('/taches');
  }

  public static function liste() {
    Auth::requireLogin();
    $user = Auth::user();
    // TODO: lire q, statut, tri, page dans Flight::request()->query
    $taches = self::repo()->listByUser($user['id']);
    Flight::render('taches/liste', ['taches' => $taches]);
  }

  public static function detail($id) {
    Auth::requireLogin();
    // TODO: tacheAutorisee($id), puis afficher la tâche et son historique
  }

  public static function showCreate() {
    Auth::requireLogin();
    // TODO: afficher le formulaire (valeurs par défaut : statut a_faire)
  }

  public static function postCreate() {
    Auth::requireLogin();
    // TODO: valider côté serveur (titre obligatoire, date limite valide)
    // TODO: éviter le double envoi
    // TODO: message de succès puis redirect /taches
  }

  public static function showEdit($id) {
    Auth::requireLogin();
    // TODO: tacheAutorisee($id), formulaire prérempli
  }

  public static function postEdit($id) {
    Auth::requireLogin();
    // TODO: tacheAutorisee($id), valider, update
  }

  public static function postDelete($id) {
    Auth::requireLogin();
    // TODO: tacheAutorisee($id), puis softDelete
  }

  public static function corbeille() {
    Auth::requireLogin();
    // TODO: liste des tâches où supprime_le IS NOT NULL
  }

  public static function postRestore($id) {
    Auth::requireLogin();
    // TODO: tacheAutorisee($id), puis restore
  }

  public static function dashboard() {
    Auth::requireLogin();
    // TODO: countByStatut, countEnRetard, période choisie
  }

  public static function admin() {
    Auth::requireAdmin();
    // TODO: total des tâches par utilisateur
  }
}
