<?php
class UserRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  public function emailExists($email) {
    $st = $this->pdo->prepare("SELECT 1 FROM users WHERE email=? LIMIT 1");
    $st->execute([(string)$email]);
    return (bool)$st->fetchColumn();
  }

  public function create($nom, $prenom, $email, $hash, $telephone) {
    $st = $this->pdo->prepare("
      INSERT INTO users(nom, prenom, email, password_hash, telephone)
      VALUES(?,?,?,?,?)
    ");
    $st->execute([(string)$nom, (string)$prenom, (string)$email, (string)$hash, (string)$telephone]);
    return $this->pdo->lastInsertId();
  }

  public function findByEmail($email) {
    // TODO: SELECT * FROM users WHERE email=? ; retourner la ligne ou null
    $st = $this->pdo->prepare("
        SELECT * FROM users WHERE email=?
    ");
    $st->execute([(string)$email]);
    $u = $st->fetch();
    return $u ? $u : null;
  }

  public function updateProfil($id, $nom, $prenom, $email) {
    // TODO: UPDATE nom, prenom, email (ne jamais modifier le rôle ici)

    
  }

  public function updatePassword($id, $hash) {
    // TODO: UPDATE password_hash
  }
}
