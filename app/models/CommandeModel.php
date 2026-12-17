<?php
require_once __DIR__ . '/JournalModel.php';

class CommandeException extends RuntimeException
{
    private array $erreurs;

    public function __construct(string $message, array $erreurs = [], ?Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
        $this->erreurs = $erreurs;
    }

    public function erreurs(): array
    {
        return $this->erreurs;
    }
}

class CommandeModel
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Flight::db();
    }

    public function compter(?int $utilisateurId = null, array $criteres = []): int
    {
        [$conditions, $parametres] = $this->conditions($utilisateurId, $criteres);
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM commande c INNER JOIN client cl ON cl.id = c.client_id WHERE ' . implode(' AND ', $conditions)
        );
        $this->lierParametres($stmt, $parametres);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function liste(int $page, int $parPage = 10, ?int $utilisateurId = null, array $criteres = []): array
    {
        [$sql, $parametres] = $this->requeteListe($utilisateurId, $criteres);
        $sql .= ' LIMIT :limite OFFSET :decalage';
        $stmt = $this->pdo->prepare($sql);
        $this->lierParametres($stmt, $parametres);
        $stmt->bindValue(':limite', $parPage, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', ($page - 1) * $parPage, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function expliquerListe(?int $utilisateurId = null, array $criteres = []): array
    {
        [$sql, $parametres] = $this->requeteListe($utilisateurId, $criteres);
        $stmt = $this->pdo->prepare('EXPLAIN QUERY PLAN ' . $sql . ' LIMIT 10 OFFSET 0');
        $this->lierParametres($stmt, $parametres);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function requeteListe(?int $utilisateurId, array $criteres): array
    {
        [$conditions, $parametres] = $this->conditions($utilisateurId, $criteres);
        $tris = [
            'numero' => 'c.id', 'date' => 'c.commande_le', 'client' => 'cl.nom',
            'statut' => 'c.statut', 'total' => 'c.total',
        ];
        $colonne = $tris[$criteres['tri'] ?? 'date'] ?? $tris['date'];
        $ordre = ($criteres['ordre'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';
        $sql = 'SELECT c.id, c.commande_le, c.statut, c.total,
                       cl.nom AS client_nom, u.nom_utilisateur AS utilisateur_nom
                FROM commande c
                INNER JOIN client cl ON cl.id = c.client_id
                INNER JOIN utilisateur u ON u.id = c.utilisateur_id
                WHERE ' . implode(' AND ', $conditions) . '
                ORDER BY ' . $colonne . ' ' . $ordre . ', c.id ' . $ordre;
        return [$sql, $parametres];
    }

    private function conditions(?int $utilisateurId, array $criteres): array
    {
        $conditions = [];
        $parametres = [];
        if ($utilisateurId !== null) {
            $conditions[] = 'c.utilisateur_id = :utilisateur_id';
            $parametres[':utilisateur_id'] = $utilisateurId;
        }
        if (($criteres['q'] ?? '') !== '') {
            $conditions[] = "(CAST(c.id AS TEXT) LIKE :numero ESCAPE '\\' OR cl.nom LIKE :client ESCAPE '\\')";
            $like = liste_like((string) $criteres['q']);
            $parametres[':numero'] = $like;
            $parametres[':client'] = $like;
        }
        $statuts = ['en_cours', 'servie', 'payee', 'annulee'];
        if (isset($criteres['statut']) && in_array($criteres['statut'], $statuts, true)) {
            $conditions[] = 'c.statut = :statut';
            $parametres[':statut'] = $criteres['statut'];
        }
        if (($criteres['en_retard'] ?? '') === '1') {
            $conditions[] = "c.statut = 'en_cours' AND datetime(c.commande_le) <= datetime('now','localtime','-30 minutes')";
        }
        if (!empty($criteres['date_debut'])) {
            $conditions[] = 'c.commande_le >= :date_debut';
            $parametres[':date_debut'] = $criteres['date_debut'];
        }
        if (!empty($criteres['date_fin'])) {
            $conditions[] = 'c.commande_le < :date_fin_exclusive';
            $parametres[':date_fin_exclusive'] = (new DateTimeImmutable($criteres['date_fin']))->modify('+1 day')->format('Y-m-d');
        }
        return [$conditions ?: ['1 = 1'], $parametres];
    }

    private function lierParametres(PDOStatement $stmt, array $parametres): void
    {
        foreach ($parametres as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
    }

    public function trouver(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT c.id, c.client_id, c.utilisateur_id, c.commande_le, c.statut, c.total,
                    cl.nom AS client_nom, cl.telephone AS client_telephone, cl.email AS client_email,
                    u.nom_utilisateur AS utilisateur_nom
             FROM commande c
             INNER JOIN client cl ON cl.id = c.client_id
             INNER JOIN utilisateur u ON u.id = c.utilisateur_id
             WHERE c.id = :id'
        );
        $stmt->execute([':id' => $id]);
        $commande = $stmt->fetch();
        if (!$commande) {
            return null;
        }
        $commande['client'] = [
            'id' => (int) $commande['client_id'],
            'nom' => $commande['client_nom'],
            'telephone' => $commande['client_telephone'],
            'email' => $commande['client_email'],
        ];
        $commande['utilisateur'] = ['nom' => $commande['utilisateur_nom']];
        return $commande;
    }

    public function lignes(int $commandeId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT lc.id, lc.produit_id, lc.quantite, lc.prix_unitaire,
                    p.nom AS produit_nom, cat.nom AS categorie
             FROM ligne_commande lc
             INNER JOIN produit p ON p.id = lc.produit_id
             LEFT JOIN categorie cat ON cat.id = p.categorie_id
             WHERE lc.commande_id = :commande_id ORDER BY lc.id'
        );
        $stmt->execute([':commande_id' => $commandeId]);
        $lignes = $stmt->fetchAll();
        foreach ($lignes as &$ligne) {
            $ligne['produit'] = ['nom' => $ligne['produit_nom'], 'categorie' => $ligne['categorie']];
        }
        unset($ligne);
        return $lignes;
    }

    public function historique(int $commandeId): array
    {
        $stmt = $this->pdo->prepare('SELECT h.ancien_statut, h.nouveau_statut, h.cree_le, u.nom_utilisateur
            FROM commande_historique h LEFT JOIN utilisateur u ON u.id = h.utilisateur_id
            WHERE h.commande_id = :id ORDER BY h.cree_le, h.id');
        $stmt->execute([':id' => $commandeId]);
        return $stmt->fetchAll();
    }

    public function clientsDisponibles(): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, nom, telephone FROM client WHERE supprime_le IS NULL ORDER BY nom'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function produitsDisponibles(): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.id, p.nom, p.prix, p.stock, p.disponible, cat.nom AS categorie
             FROM produit p LEFT JOIN categorie cat ON cat.id = p.categorie_id
             WHERE p.supprime_le IS NULL AND p.disponible = 1 ORDER BY p.nom'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function produitsPourModification(int $commandeId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.id, p.nom, p.prix, p.stock, p.disponible, p.supprime_le,
                    cat.nom AS categorie
             FROM produit p LEFT JOIN categorie cat ON cat.id = p.categorie_id
             WHERE p.supprime_le IS NULL
               AND (p.disponible = 1
                    OR p.id IN (SELECT produit_id FROM ligne_commande WHERE commande_id = :commande_id))
             ORDER BY p.nom'
        );
        $stmt->execute([':commande_id' => $commandeId]);
        return $stmt->fetchAll();
    }

    public function creer(int $clientId, int $utilisateurId, array $quantites): int
    {
        $this->pdo->beginTransaction();
        try {
            $this->verifierClient($clientId);
            $lignes = $this->preparerLignes($quantites);
            $total = $this->calculerTotal($lignes);
            $stmt = $this->pdo->prepare(
                "INSERT INTO commande (client_id, utilisateur_id, commande_le, statut, total)
                 VALUES (:client_id, :utilisateur_id, :commande_le, 'en_cours', :total)"
            );
            $stmt->execute([
                ':client_id' => $clientId,
                ':utilisateur_id' => $utilisateurId,
                ':commande_le' => date('Y-m-d H:i:s'),
                ':total' => $total,
            ]);
            $commandeId = (int) $this->pdo->lastInsertId();
            $this->insererLignes($commandeId, $lignes);
            $historique = $this->pdo->prepare('INSERT INTO commande_historique (commande_id, ancien_statut, nouveau_statut, utilisateur_id, cree_le) VALUES (:id, :ancien, :nouveau, :utilisateur, :date)');
            $historique->execute([':id' => $commandeId, ':ancien' => 'créée', ':nouveau' => 'en_cours', ':utilisateur' => $utilisateurId, ':date' => date('Y-m-d H:i:s')]);
            $this->pdo->commit();
            return $commandeId;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            if ($e instanceof CommandeException) {
                throw $e;
            }
            throw new CommandeException('Impossible d’enregistrer la commande. Réessayez.', [
                'general' => 'Impossible d’enregistrer la commande. Réessayez.',
            ], $e);
        }
    }

    public function modifier(int $commandeId, array $quantites): void
    {
        $this->pdo->beginTransaction();
        try {
            $commande = $this->etatCommande($commandeId);
            if (!$commande || $commande['statut'] !== 'en_cours') {
                throw new CommandeException('Cette commande ne peut plus être modifiée.', [
                    'general' => 'Cette commande ne peut plus être modifiée.',
                ]);
            }
            $stmt = $this->pdo->prepare(
                'SELECT produit_id, quantite, prix_unitaire FROM ligne_commande WHERE commande_id = :id'
            );
            $stmt->execute([':id' => $commandeId]);
            $existantes = [];
            foreach ($stmt->fetchAll() as $ligne) {
                $existantes[(int) $ligne['produit_id']] = [
                    'quantite' => (int) $ligne['quantite'],
                    'prix_unitaire' => (int) $ligne['prix_unitaire'],
                ];
            }

            $lignes = $this->preparerLignes($quantites, $existantes);
            $total = $this->calculerTotal($lignes);
            $delete = $this->pdo->prepare('DELETE FROM ligne_commande WHERE commande_id = :id');
            $delete->execute([':id' => $commandeId]);
            $this->insererLignes($commandeId, $lignes);
            $update = $this->pdo->prepare(
                "UPDATE commande SET total = :total WHERE id = :id AND statut = 'en_cours'"
            );
            $update->execute([':total' => $total, ':id' => $commandeId]);
            if ($update->rowCount() !== 1) {
                throw new CommandeException('Cette commande ne peut plus être modifiée.', [
                    'general' => 'Cette commande ne peut plus être modifiée.',
                ]);
            }
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            if ($e instanceof CommandeException) {
                throw $e;
            }
            throw new CommandeException('Impossible de modifier la commande. Réessayez.', [
                'general' => 'Impossible de modifier la commande. Réessayez.',
            ], $e);
        }
    }

    public function changerStatut(int $commandeId, string $nouveauStatut): void
    {
        $this->pdo->beginTransaction();
        try {
            $commande = $this->etatCommande($commandeId);
            if (!$commande) {
                throw new CommandeException('Cette commande est introuvable.');
            }
            $ancienStatut = $commande['statut'];
            $transitions = [
                'en_cours' => ['servie', 'annulee'],
                'servie' => ['payee', 'annulee'],
                'payee' => [],
                'annulee' => [],
            ];
            if (!in_array($nouveauStatut, $transitions[$ancienStatut] ?? [], true)) {
                throw new CommandeException('Cette transition de statut n’est pas autorisée.');
            }

            if ($ancienStatut === 'en_cours' && $nouveauStatut === 'servie') {
                $this->decrementerStock($commandeId);
            } elseif ($ancienStatut === 'servie' && $nouveauStatut === 'annulee') {
                $this->rendreStock($commandeId);
            }
            $stmt = $this->pdo->prepare('UPDATE commande SET statut = :statut WHERE id = :id');
            $stmt->execute([':statut' => $nouveauStatut, ':id' => $commandeId]);
            $historique = $this->pdo->prepare('INSERT INTO commande_historique (commande_id, ancien_statut, nouveau_statut, utilisateur_id, cree_le) VALUES (:id, :ancien, :nouveau, :utilisateur, :date)');
            $historique->execute([
                ':id' => $commandeId, ':ancien' => $ancienStatut, ':nouveau' => $nouveauStatut,
                ':utilisateur' => (int) (($_SESSION['utilisateur']['id'] ?? 0) ?: 0), ':date' => date('Y-m-d H:i:s'),
            ]);
            JournalModel::enregistrer('statut_commande_modifie', 'commande', $commandeId, ['ancien' => $ancienStatut, 'nouveau' => $nouveauStatut]);
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            if ($e instanceof CommandeException) {
                throw $e;
            }
            throw new CommandeException('Impossible de changer le statut de la commande.', [], $e);
        }
    }

    private function verifierClient(int $clientId): void
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM client WHERE id = :id AND supprime_le IS NULL');
        $stmt->execute([':id' => $clientId]);
        if (!$stmt->fetchColumn()) {
            throw new CommandeException('Le client sélectionné est introuvable.', [
                'client_id' => 'Choisissez un client existant.',
            ]);
        }
    }

    private function preparerLignes(array $quantites, array $existantes = []): array
    {
        $lignes = [];
        foreach ($quantites as $idBrut => $quantiteBrute) {
            if (!preg_match('/^[1-9][0-9]*$/', (string) $idBrut)) {
                throw new CommandeException('La sélection de produits est invalide.', [
                    'quantites' => [],
                    'general' => 'La sélection de produits est invalide.',
                ]);
            }
            $produitId = (int) $idBrut;
            if (!is_scalar($quantiteBrute)) {
                $this->erreurQuantite($produitId, 'Saisissez une quantité entière de 0 à 99.');
            }
            $texte = trim((string) $quantiteBrute);
            if ($texte === '') {
                continue;
            }
            $quantite = $this->entierNaturel($texte);
            if ($quantite === null || $quantite > 99) {
                $this->erreurQuantite($produitId, 'Saisissez une quantité entière de 0 à 99.');
            }
            if ($quantite === 0) {
                continue;
            }

            $stmt = $this->pdo->prepare(
                'SELECT id, nom, prix, stock, disponible, supprime_le FROM produit WHERE id = :id'
            );
            $stmt->execute([':id' => $produitId]);
            $produit = $stmt->fetch();
            if (!$produit) {
                $this->erreurProduit($produitId, 'Ce produit n’existe plus.');
            }

            $ancienne = $existantes[$produitId] ?? null;
            if ($produit['supprime_le'] !== null
                && (!$ancienne || $quantite > $ancienne['quantite'])) {
                $this->erreurProduit($produitId, 'Le produit « ' . $produit['nom'] . ' » n’est plus disponible.');
            }
            if ((int) $produit['disponible'] !== 1
                && (!$ancienne || $quantite > $ancienne['quantite'])) {
                $this->erreurProduit($produitId, 'Le produit « ' . $produit['nom'] . ' » n’est pas disponible.');
            }
            if ($quantite > (int) $produit['stock']) {
                $this->erreurProduit(
                    $produitId,
                    'Stock insuffisant pour « ' . $produit['nom'] . ' » (stock disponible : ' . (int) $produit['stock'] . ').'
                );
            }
            $lignes[] = [
                'produit_id' => $produitId,
                'quantite' => $quantite,
                'prix_unitaire' => $ancienne['prix_unitaire'] ?? (int) $produit['prix'],
            ];
        }

        if (!$lignes) {
            throw new CommandeException('Choisissez au moins un produit.', [
                'quantites' => [],
                'general' => 'Choisissez au moins un produit avec une quantité supérieure à zéro.',
            ]);
        }
        return $lignes;
    }

    private function calculerTotal(array $lignes): int
    {
        $total = 0;
        foreach ($lignes as $ligne) {
            if ($ligne['prix_unitaire'] > intdiv(PHP_INT_MAX, $ligne['quantite'])) {
                throw new CommandeException('Le total de la commande dépasse le montant autorisé.', [
                    'general' => 'Le total de la commande dépasse le montant autorisé.',
                ]);
            }
            $sousTotal = $ligne['prix_unitaire'] * $ligne['quantite'];
            if ($sousTotal > PHP_INT_MAX - $total) {
                throw new CommandeException('Le total de la commande dépasse le montant autorisé.', [
                    'general' => 'Le total de la commande dépasse le montant autorisé.',
                ]);
            }
            $total += $sousTotal;
        }
        return $total;
    }

    private function insererLignes(int $commandeId, array $lignes): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO ligne_commande (commande_id, produit_id, quantite, prix_unitaire)
             VALUES (:commande_id, :produit_id, :quantite, :prix_unitaire)'
        );
        foreach ($lignes as $ligne) {
            $stmt->execute([
                ':commande_id' => $commandeId,
                ':produit_id' => $ligne['produit_id'],
                ':quantite' => $ligne['quantite'],
                ':prix_unitaire' => $ligne['prix_unitaire'],
            ]);
        }
    }

    private function etatCommande(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, statut FROM commande WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    private function erreurQuantite(int $produitId, string $message): void
    {
        throw new CommandeException($message, ['quantites' => [(string) $produitId => $message]]);
    }

    private function erreurProduit(int $produitId, string $message): void
    {
        throw new CommandeException($message, [
            'quantites' => [(string) $produitId => $message],
            'general' => $message,
        ]);
    }

    private function entierNaturel(string $texte): ?int
    {
        if (!preg_match('/^[0-9]+$/D', $texte)) {
            return null;
        }
        $normalise = ltrim($texte, '0');
        $normalise = $normalise === '' ? '0' : $normalise;
        if (strlen($normalise) > strlen((string) PHP_INT_MAX)) {
            return null;
        }
        $valeur = filter_var($normalise, FILTER_VALIDATE_INT);
        return $valeur === false ? null : $valeur;
    }

    private function decrementerStock(int $commandeId): void
    {
        $stmt = $this->pdo->prepare(
            'SELECT lc.produit_id, lc.quantite, p.nom, p.stock
             FROM ligne_commande lc INNER JOIN produit p ON p.id = lc.produit_id
             WHERE lc.commande_id = :commande_id'
        );
        $stmt->execute([':commande_id' => $commandeId]);
        $lignes = $stmt->fetchAll();
        foreach ($lignes as $ligne) {
            if ((int) $ligne['stock'] < (int) $ligne['quantite']) {
                throw new CommandeException(
                    'Stock insuffisant pour « ' . $ligne['nom'] . ' » (stock disponible : ' . (int) $ligne['stock'] . ').'
                );
            }
        }
        $update = $this->pdo->prepare(
            'UPDATE produit SET stock = stock - :quantite
             WHERE id = :id AND stock >= :quantite'
        );
        foreach ($lignes as $ligne) {
            $update->execute([':quantite' => $ligne['quantite'], ':id' => $ligne['produit_id']]);
            if ($update->rowCount() !== 1) {
                throw new CommandeException('Le stock a changé. Réessayez le changement de statut.');
            }
        }
    }

    private function rendreStock(int $commandeId): void
    {
        $stmt = $this->pdo->prepare(
            'SELECT produit_id, quantite FROM ligne_commande WHERE commande_id = :commande_id'
        );
        $stmt->execute([':commande_id' => $commandeId]);
        $update = $this->pdo->prepare('UPDATE produit SET stock = stock + :quantite WHERE id = :id');
        foreach ($stmt->fetchAll() as $ligne) {
            $update->execute([':quantite' => $ligne['quantite'], ':id' => $ligne['produit_id']]);
        }
    }
}
