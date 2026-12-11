<?php
class JournalController
{
    public function liste(): void
    {
        $cheminDemande = (string) parse_url(Flight::request()->url, PHP_URL_PATH);
        $baseDemande = rtrim((string) Flight::request()->base, '/');
        if ($baseDemande !== '' && strpos($cheminDemande, $baseDemande) === 0) $cheminDemande = substr($cheminDemande, strlen($baseDemande));
        $cheminRoute = $cheminDemande === '/admin/journal' ? '/admin/journal' : '/journal';
        $page = filter_var(liste_get('page'), FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
        $parPage = 25;
        $action = liste_texte('action', 80);
        $utilisateurId = liste_entier('utilisateur_id');
        $debut = liste_date('date_debut');
        $fin = liste_date('date_fin');
        $criteresUrl = ['action' => $action, 'utilisateur_id' => $utilisateurId, 'date_debut' => $debut, 'date_fin' => $fin];
        $conditions = ['1 = 1']; $params = [];
        if ($action !== '') { $conditions[] = 'a.action = :action'; $params[':action'] = $action; }
        if ($utilisateurId !== null) { $conditions[] = 'a.utilisateur_id = :uid'; $params[':uid'] = $utilisateurId; }
        if ($debut !== '') { $conditions[] = 'a.cree_le >= :debut'; $params[':debut'] = $debut . ' 00:00:00'; }
        if ($fin !== '') { $conditions[] = 'a.cree_le < :fin'; $params[':fin'] = (new DateTimeImmutable($fin))->modify('+1 day')->format('Y-m-d') . ' 00:00:00'; }
        $where = implode(' AND ', $conditions);
        $pdo = Flight::db();
        $count = $pdo->prepare('SELECT COUNT(*) FROM audit_log a WHERE ' . $where); $count->execute($params); $total = (int) $count->fetchColumn();
        $stmt = $pdo->prepare('SELECT a.id, a.action, a.cible_type, a.cible_id, a.details, a.cree_le, u.nom_utilisateur, u.email
            FROM audit_log a LEFT JOIN utilisateur u ON u.id = a.utilisateur_id WHERE ' . $where . '
            ORDER BY a.cree_le DESC, a.id DESC LIMIT :limite OFFSET :offset');
        foreach ($params as $key => $value) $stmt->bindValue($key, $value);
        $stmt->bindValue(':limite', $parPage, PDO::PARAM_INT); $stmt->bindValue(':offset', ((int) $page - 1) * $parPage, PDO::PARAM_INT); $stmt->execute();
        $actions = $pdo->query('SELECT DISTINCT action FROM audit_log ORDER BY action')->fetchAll(PDO::FETCH_COLUMN);
        $utilisateurs = $pdo->query('SELECT DISTINCT u.id, u.nom_utilisateur FROM utilisateur u INNER JOIN audit_log a ON a.utilisateur_id = u.id ORDER BY u.nom_utilisateur')->fetchAll();
        Flight::render('journal/liste', [
            'entrees' => $stmt->fetchAll(), 'actions' => $actions, 'utilisateurs' => $utilisateurs,
            'filtres' => compact('action', 'utilisateurId', 'debut', 'fin'), 'criteresUrl' => $criteresUrl, 'total' => $total,
            'page' => (int) $page, 'nbPages' => max(1, (int) ceil($total / $parPage)),
            'cheminRoute' => $cheminRoute,
            'base' => rtrim((string) Flight::request()->base, '/'),
        ]);
    }
}
