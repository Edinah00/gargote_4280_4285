<?php
class TableauBordRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Flight::db();
    }

    public function indicateursGestionnaire(): array
    {
        $resume = $this->pdo->query(
            "SELECT COUNT(*) AS commandes_total,
                    SUM(CASE WHEN statut = 'en_cours' THEN 1 ELSE 0 END) AS commandes_en_cours,
                    SUM(CASE WHEN statut = 'servie' THEN 1 ELSE 0 END) AS commandes_servies,
                    COALESCE(SUM(CASE WHEN statut = 'payee' AND date(commande_le) = date('now','localtime') THEN total ELSE 0 END), 0) AS ventes_jour,
                    COALESCE(SUM(CASE WHEN statut = 'payee' AND strftime('%Y-%m', commande_le) = strftime('%Y-%m','now','localtime') THEN total ELSE 0 END), 0) AS ventes_mois
             FROM commande"
        )->fetch();

        $resume['clients_actifs'] = (int) $this->pdo->query('SELECT COUNT(*) FROM client WHERE supprime_le IS NULL')->fetchColumn();
        $resume['produits_disponibles'] = (int) $this->pdo->query('SELECT COUNT(*) FROM produit WHERE supprime_le IS NULL AND disponible = 1')->fetchColumn();

        $resume['stock_faible'] = $this->pdo->query(
            'SELECT id, nom, stock FROM produit WHERE supprime_le IS NULL AND disponible = 1 AND stock <= 5 ORDER BY stock, nom LIMIT 6'
        )->fetchAll();
        $resume['meilleures_ventes'] = $this->pdo->query(
            "SELECT p.nom, SUM(lc.quantite) AS quantite
             FROM ligne_commande lc
             JOIN produit p ON p.id = lc.produit_id
             JOIN commande c ON c.id = lc.commande_id
             WHERE c.statut = 'payee' AND strftime('%Y-%m', c.commande_le) = strftime('%Y-%m','now','localtime')
             GROUP BY p.id, p.nom ORDER BY quantite DESC, p.nom LIMIT 5"
        )->fetchAll();
        $resume['ventes_7_jours'] = $this->ventes7Jours();
        return $resume;
    }

    public function indicateursAdministrateur(): array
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
        $resume['ventes_7_jours'] = $this->ventes7Jours();
        return $resume;
    }

    private function ventes7Jours(): array
    {
        $stmt = $this->pdo->query(
            "SELECT date(commande_le) AS jour, COALESCE(SUM(CASE WHEN statut = 'payee' THEN total ELSE 0 END), 0) AS ventes
             FROM commande WHERE date(commande_le) >= date('now','-6 days','localtime')
             GROUP BY date(commande_le)"
        );
        $parJour = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $parJour[$ligne['jour']] = (int) $ligne['ventes'];
        }

        $jours = [];
        for ($i = 6; $i >= 0; $i--) {
            $jour = new DateTimeImmutable("-$i days", new DateTimeZone(date_default_timezone_get()));
            $cle = $jour->format('Y-m-d');
            $jours[] = ['date' => $cle, 'label' => $jour->format('d/m'), 'ventes' => $parJour[$cle] ?? 0];
        }
        return $jours;
    }
}
