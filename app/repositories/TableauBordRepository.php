<?php
class TableauBordRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Flight::db();
    }

    public function indicateursGestionnaire(string $periode = '7j'): array
    {
        $resume = $this->pdo->query(
            "SELECT COUNT(*) AS commandes_total,
                    SUM(CASE WHEN date(commande_le) = date('now','localtime') THEN 1 ELSE 0 END) AS commandes_jour,
                    SUM(CASE WHEN statut = 'en_cours' THEN 1 ELSE 0 END) AS commandes_en_cours,
                    SUM(CASE WHEN statut = 'servie' THEN 1 ELSE 0 END) AS commandes_servies,
                    COALESCE(SUM(CASE WHEN statut = 'payee' AND date(commande_le) = date('now','localtime') THEN total ELSE 0 END), 0) AS ventes_jour,
                    COALESCE(SUM(CASE WHEN statut = 'payee' AND strftime('%Y-%m', commande_le) = strftime('%Y-%m','now','localtime') THEN total ELSE 0 END), 0) AS ventes_mois
             FROM commande"
        )->fetch();

        $resume['clients_actifs'] = (int) $this->pdo->query('SELECT COUNT(*) FROM client WHERE supprime_le IS NULL')->fetchColumn();
        $resume['produits_disponibles'] = (int) $this->pdo->query('SELECT COUNT(*) FROM produit WHERE supprime_le IS NULL AND disponible = 1')->fetchColumn();

        $resume['stock_faible'] = $this->pdo->query(
            "SELECT id, nom, stock FROM produit WHERE supprime_le IS NULL AND disponible = 1
             AND stock <= CAST((SELECT valeur FROM parametre_application WHERE cle = 'seuil_stock_bas') AS INTEGER)
             ORDER BY stock, nom LIMIT 6"
        )->fetchAll();
        $resume['stock_faible_total'] = (int) $this->pdo->query(
            "SELECT COUNT(*) FROM produit WHERE supprime_le IS NULL AND disponible = 1
             AND stock <= CAST((SELECT valeur FROM parametre_application WHERE cle = 'seuil_stock_bas') AS INTEGER)"
        )->fetchColumn();
        $resume['commandes_retard'] = $this->pdo->query(
            "SELECT c.id, c.commande_le, cl.nom AS client_nom FROM commande c
             JOIN client cl ON cl.id = c.client_id
             WHERE c.statut = 'en_cours' AND datetime(c.commande_le) <= datetime('now','localtime','-30 minutes')
             ORDER BY c.commande_le LIMIT 6"
        )->fetchAll();
        $resume['commandes_retard_total'] = (int) $this->pdo->query(
            "SELECT COUNT(*) FROM commande WHERE statut = 'en_cours' AND datetime(commande_le) <= datetime('now','localtime','-30 minutes')"
        )->fetchColumn();
        $resume['seuil_stock_bas'] = (int) $this->pdo->query("SELECT valeur FROM parametre_application WHERE cle = 'seuil_stock_bas'")->fetchColumn();
        $resume['meilleures_ventes'] = $this->pdo->query(
            "SELECT p.nom, SUM(lc.quantite) AS quantite
             FROM ligne_commande lc
             JOIN produit p ON p.id = lc.produit_id
             JOIN commande c ON c.id = lc.commande_id
             WHERE c.statut = 'payee' AND strftime('%Y-%m', c.commande_le) = strftime('%Y-%m','now','localtime')
             GROUP BY p.id, p.nom ORDER BY quantite DESC, p.nom LIMIT 5"
        )->fetchAll();
        $resume['ventes_periode'] = $this->ventesPeriode($periode);
        $resume['notifications_activees'] = (int) ($_SESSION['notifications'] ?? 1) === 1;
        return $resume;
    }

    public function indicateursAdministrateur(string $periode = '7j'): array
    {
        $resume = [
            'utilisateurs_total' => (int) $this->pdo->query('SELECT COUNT(*) FROM utilisateur')->fetchColumn(),
            'clients_total' => (int) $this->pdo->query('SELECT COUNT(*) FROM client WHERE supprime_le IS NULL')->fetchColumn(),
            'produits_total' => (int) $this->pdo->query('SELECT COUNT(*) FROM produit WHERE supprime_le IS NULL')->fetchColumn(),
            'commandes_total' => (int) $this->pdo->query('SELECT COUNT(*) FROM commande')->fetchColumn(),
            'ventes_total' => (int) $this->pdo->query("SELECT COALESCE(SUM(total),0) FROM commande WHERE statut = 'payee'")->fetchColumn(),
            'repartition_roles' => $this->pdo->query(
                'SELECT r.nom, COUNT(u.id) AS total FROM role r LEFT JOIN utilisateur u ON u.role_id = r.id GROUP BY r.id, r.nom ORDER BY r.id'
            )->fetchAll(),
            'inscriptions_30_jours' => (int) $this->pdo->query("SELECT COUNT(*) FROM utilisateur WHERE date(cree_le) >= date('now','-29 days','localtime')")->fetchColumn(),
            'derniers_comptes' => $this->pdo->query(
                'SELECT u.nom_utilisateur, u.email, u.cree_le, r.nom AS role FROM utilisateur u JOIN role r ON r.id = u.role_id ORDER BY u.cree_le DESC, u.id DESC LIMIT 6'
            )->fetchAll(),
        ];
        $resume['commandes_jour'] = (int) $this->pdo->query(
            "SELECT COUNT(*) FROM commande WHERE date(commande_le) = date('now','localtime')"
        )->fetchColumn();
        $resume['ventes_periode'] = $this->ventesPeriode($periode);
        return $resume;
    }

    private function ventesPeriode(string $periode): array
    {
        if ($periode === '12m') {
            $stmt = $this->pdo->query(
                "SELECT strftime('%Y-%m-01', commande_le) AS cle,
                        COALESCE(SUM(CASE WHEN statut = 'payee' THEN total ELSE 0 END), 0) AS ventes
                 FROM commande
                 WHERE date(commande_le) >= date('now','localtime','start of month','-11 months')
                 GROUP BY strftime('%Y-%m', commande_le)"
            );
            $parMois = [];
            foreach ($stmt->fetchAll() as $ligne) {
                $parMois[$ligne['cle']] = (int) $ligne['ventes'];
            }

            $points = [];
            $moisActuel = new DateTimeImmutable('first day of this month', new DateTimeZone(date_default_timezone_get()));
            for ($i = 11; $i >= 0; $i--) {
                $mois = $moisActuel->modify('-' . $i . ' months');
                $cle = $mois->format('Y-m-01');
                $points[] = ['date' => $cle, 'label' => $mois->format('m/y'), 'ventes' => $parMois[$cle] ?? 0];
            }
            return $points;
        }

        $nombreJours = $periode === '30j' ? 30 : 7;
        $decalage = $nombreJours - 1;
        $stmt = $this->pdo->query(
            "SELECT date(commande_le) AS cle,
                    COALESCE(SUM(CASE WHEN statut = 'payee' THEN total ELSE 0 END), 0) AS ventes
             FROM commande
             WHERE date(commande_le) >= date('now','localtime','-{$decalage} days')
             GROUP BY date(commande_le)"
        );
        $parJour = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $parJour[$ligne['cle']] = (int) $ligne['ventes'];
        }

        $points = [];
        $aujourdhui = new DateTimeImmutable('today', new DateTimeZone(date_default_timezone_get()));
        $formatEtiquette = $nombreJours === 30 ? 'd' : 'd/m';
        for ($i = $nombreJours - 1; $i >= 0; $i--) {
            $jour = $aujourdhui->modify('-' . $i . ' days');
            $cle = $jour->format('Y-m-d');
            $points[] = ['date' => $cle, 'label' => $jour->format($formatEtiquette), 'ventes' => $parJour[$cle] ?? 0];
        }
        return $points;
    }
}
