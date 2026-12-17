<?php

class JournalModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Flight::db();
    }

    public function compter(array $criteres): int
    {
        [$where, $params] = $this->conditions($criteres);
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM audit_log a WHERE ' . $where);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function liste(array $criteres, int $page, int $parPage): array
    {
        [$where, $params] = $this->conditions($criteres);
        $stmt = $this->pdo->prepare(
            'SELECT a.id, a.action, a.cible_type, a.cible_id, a.details, a.cree_le, u.nom_utilisateur, u.email
             FROM audit_log a
             LEFT JOIN utilisateur u ON u.id = a.utilisateur_id
             WHERE ' . $where . '
             ORDER BY a.cree_le DESC, a.id DESC
             LIMIT :limite OFFSET :offset'
        );
        foreach ($params as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limite', $parPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', ($page - 1) * $parPage, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function actions(): array
    {
        return $this->pdo->query('SELECT DISTINCT action FROM audit_log ORDER BY action')->fetchAll(PDO::FETCH_COLUMN);
    }

    public function utilisateurs(): array
    {
        return $this->pdo->query(
            'SELECT DISTINCT u.id, u.nom_utilisateur
             FROM utilisateur u
             INNER JOIN audit_log a ON a.utilisateur_id = u.id
             ORDER BY u.nom_utilisateur'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    private function conditions(array $criteres): array
    {
        $conditions = ['1 = 1'];
        $params = [];

        $action = trim((string) ($criteres['action'] ?? ''));
        if ($action !== '') {
            $conditions[] = 'a.action = :action';
            $params[':action'] = $action;
        }

        $utilisateurId = filter_var($criteres['utilisateur_id'] ?? null, FILTER_VALIDATE_INT);
        if ($utilisateurId !== false && $utilisateurId !== null && $utilisateurId > 0) {
            $conditions[] = 'a.utilisateur_id = :utilisateur_id';
            $params[':utilisateur_id'] = (int) $utilisateurId;
        }

        $debut = (string) ($criteres['date_debut'] ?? '');
        if ($debut !== '') {
            $conditions[] = 'a.cree_le >= :date_debut';
            $params[':date_debut'] = $debut . ' 00:00:00';
        }

        $fin = (string) ($criteres['date_fin'] ?? '');
        if ($fin !== '') {
            $conditions[] = 'a.cree_le < :date_fin';
            $params[':date_fin'] = (new DateTimeImmutable($fin))->modify('+1 day')->format('Y-m-d') . ' 00:00:00';
        }

        return [implode(' AND ', $conditions), $params];
    }

    // ---- écriture du journal (ancien JournalActions) ----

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
