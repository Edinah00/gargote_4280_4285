<?php
class AuthController {

  public static function showRegister() {
    Flight::render('auth/register', [
      'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
      'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
      'success' => false
    ]);
  }

  public static function validateRegisterAjax() {
    header('Content-Type: application/json; charset=utf-8');

    try {
      $pdo  = Flight::db();
      $repo = new UserRepository($pdo);

      $req = Flight::request();

      $input = [
        'nom' => $req->data->nom,
        'prenom' => $req->data->prenom,
        'email' => $req->data->email,
        'password' => $req->data->password,
        'confirm_password' => $req->data->confirm_password,
        'telephone' => $req->data->telephone,
      ];

      $res = Validator::validateRegister($input, $repo);

      Flight::json([
        'ok' => $res['ok'],
        'errors' => $res['errors'],
        'values' => $res['values'],
      ]);
    } catch (Throwable $e) {
      http_response_code(500);
      Flight::json([
        'ok' => false,
        'errors' => ['_global' => 'Erreur serveur lors de la validation.'],
        'values' => []
      ]);
    }
  }

  public static function postRegister() {
    $pdo  = Flight::db();
    $repo = new UserRepository($pdo);
    $svc  = new UserService($repo);

    $req = Flight::request();

    $input = [
      'nom' => $req->data->nom,
      'prenom' => $req->data->prenom,
      'email' => $req->data->email,
      'password' => $req->data->password,
      'confirm_password' => $req->data->confirm_password,
      'telephone' => $req->data->telephone,
    ];

    $res = Validator::validateRegister($input, $repo);

    if ($res['ok']) {
      $svc->register($res['values'], (string)$input['password']);
      Flight::render('auth/register', [
        'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
        'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
        'success' => true
      ]);
      return;
    }

    Flight::render('auth/register', [
      'values' => $res['values'],
      'errors' => $res['errors'],
      'success' => false
    ]);
  }

  public static function showLogin() {
    Flight::render('auth/login', ['error' => '']);
  }

  public static function postLogin() {
    $req = Flight::request();
    $email = trim((string)$req->data->email);
    $password = (string)$req->data->password;
    $repo = new UserRepository(Flight::db());

    // TODO: $user = $repo->findByEmail($email)
    // TODO: password_verify($password, $user['password_hash'])
    // TODO: erreur générique "Identifiants incorrects" (jamais "email inconnu")
    // TODO: limiter les tentatives (compteur en session ou en base)
    // TODO: session_regenerate_id(true); $_SESSION['user'] = ['id'=>..., 'nom'=>..., 'role'=>...]
    // TODO: Flight::redirect('/taches')
    Flight::render('auth/login', ['error' => 'TODO']);
  }

  public static function logout() {
    session_destroy();
    Flight::redirect('/login');
  }

  public static function showProfil() {
    Auth::requireLogin();
    // TODO: afficher nom, prénom, email
  }

  public static function postProfil() {
    Auth::requireLogin();
    // TODO: valider puis updateProfil (le rôle ne vient jamais du formulaire)
  }

  public static function postPassword() {
    Auth::requireLogin();
    // TODO: vérifier l'ancien mot de passe, valider le nouveau (min 8), puis updatePassword
  }

  public static function forgotPassword() {
    // TODO: générer un jeton avec expiration, table reset_token
  }
}
