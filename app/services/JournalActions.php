<?php
class JournalActions
{
    public static function enregistrer(string $action, ?string $type = null, ?int $cibleId = null, array $details = [], ?int $utilisateurId = null): void
    {
        $utilisateurId = $utilisateurId ?? (int) (($_SESSION['utilisateur']['id'] ?? 0) ?: 0);
        $stmt = Flight::db()->prepare(
            'INSERT INTO audit_log (utilisateur_id, action, cible_type, cible_id, details, cree_le)
             VALUES (:utilisateur_id, :action, :type, :cible_id, :details, :cree_le)'
        );
        $stmt->execute([
            ':utilisateur_id' => $utilisateurId > 0 ? $utilisateurId : null,
            ':action' => $action,
            ':type' => $type,
            ':cible_id' => $cibleId,
            ':details' => $details ? json_encode($details, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) : null,
            ':cree_le' => date('Y-m-d H:i:s'),
        ]);
    }
}
