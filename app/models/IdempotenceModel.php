<?php
class IdempotenceModel
{
    public static function nouveau(): string { return bin2hex(random_bytes(32)); }

    public static function reserver(string $jeton, string $operation): bool
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $jeton)) return false;
        $pdo = Flight::db();
        $pdo->prepare("DELETE FROM requete_idempotente WHERE cree_le < datetime('now','-2 days')")->execute();
        $stmt = $pdo->prepare('INSERT OR IGNORE INTO requete_idempotente (jeton_hash, utilisateur_id, operation, cree_le) VALUES (:hash, :uid, :operation, :date)');
        $uid = (int) ($_SESSION['utilisateur']['id'] ?? 0);
        $stmt->execute([':hash' => hash('sha256', $jeton), ':uid' => $uid > 0 ? $uid : null, ':operation' => $operation, ':date' => date('Y-m-d H:i:s')]);
        return $stmt->rowCount() === 1;
    }
}
