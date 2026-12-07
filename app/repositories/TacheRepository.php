<?php
class TacheRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  public function listByUser($userId) {
    // TODO: recherche (LIKE), filtre statut, tri, LIMIT/OFFSET (pagination)
    $st = $this->pdo->prepare(
      "SELECT * FROM taches WHERE user_id=? AND supprime_le IS NULL ORDER BY id DESC"
    );
    $st->execute([(int)$userId]);
    return $st->fetchAll();
  }

  public function find($id) {
    // TODO: SELECT * FROM taches WHERE id=? ; retourner la ligne ou null
  }

  public function create($userId, $titre, $description, $dateLimite) {
    // TODO: INSERT INTO taches ; retourner lastInsertId
  }

  public function update($id, $titre, $description, $statut, $dateLimite) {
    // TODO: UPDATE ; enregistrer le changement de statut dans l'historique
  }

  public function softDelete($id) {
    // TODO: UPDATE taches SET supprime_le = datetime('now') WHERE id=?
  }

  public function restore($id) {
    // TODO: UPDATE taches SET supprime_le = NULL WHERE id=?
  }

  public function countByStatut($userId) {
    // TODO: SELECT statut, COUNT(*) ... GROUP BY statut (tableau de bord)
  }

  public function countEnRetard($userId) {
    // TODO: date_limite < date('now') ET statut != 'termine'
  }
}
