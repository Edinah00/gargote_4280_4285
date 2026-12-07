<?php
class Auth {

  public static function user() {
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
  }

  public static function requireLogin() {
    if (!self::user()) {
      Flight::redirect('/login');
      exit;
    }
  }

  public static function requireAdmin() {
    self::requireLogin();
    // TODO: si role != 'admin' -> http_response_code(403) + message, puis exit
    if(role != 'admin') {
      
    }
  }
}
