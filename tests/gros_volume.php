<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/repositories/CommandeRepository.php';
require_once __DIR__ . '/../app/repositories/ClientLectureRepository.php';

$source = __DIR__ . '/../database/gargote.db';
if (!is_file($source)) {
    fwrite(STDERR, "Base absente. Créez-la avec ./script_creation.sh avant le test.\n");
    exit(1);
}

$copie = tempnam(sys_get_temp_dir(), 'gargote-volume-');
if ($copie === false || !copy($source, $copie)) {
    throw new RuntimeException('Impossible de copier la base vers /tmp.');
}

try {
    $pdo = new PDO('sqlite:' . $copie, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $clientDepart = (int) $pdo->query('SELECT COALESCE(MAX(id), 0) + 1 FROM client')->fetchColumn();
    $utilisateurId = (int) $pdo->query('SELECT id FROM utilisateur ORDER BY id LIMIT 1')->fetchColumn();
    $produits = $pdo->query('SELECT id, prix FROM produit WHERE supprime_le IS NULL ORDER BY id LIMIT 2')->fetchAll();
    if (!$utilisateurId || count($produits) < 2) {
        throw new RuntimeException('La base copiée ne contient pas les données de référence nécessaires.');
    }

    $pdo->beginTransaction();
    $clientInsert = $pdo->prepare('INSERT INTO client (nom, email, telephone, cree_le) VALUES (:nom, :email, :telephone, :cree_le)');
    for ($i = 0; $i < 5000; $i++) {
        $clientInsert->execute([
            ':nom' => sprintf('Volume client %04d', $i),
            ':email' => sprintf('volume-%04d@example.test', $i),
            ':telephone' => sprintf('039%07d', $i),
            ':cree_le' => sprintf('2025-%02d-%02d 09:00:00', 1 + intdiv($i % 365, 31), 1 + ($i % 28)),
        ]);
    }

    $commandeInsert = $pdo->prepare('INSERT INTO commande (client_id, utilisateur_id, commande_le, statut, total) VALUES (:client_id, :utilisateur_id, :commande_le, :statut, :total)');
    $ligneInsert = $pdo->prepare('INSERT INTO ligne_commande (commande_id, produit_id, quantite, prix_unitaire) VALUES (:commande_id, :produit_id, :quantite, :prix_unitaire)');
    $dateDepart = new DateTimeImmutable('2025-01-01 08:00:00');
    $statuts = ['en_cours', 'servie', 'payee', 'annulee'];
    for ($i = 0; $i < 20000; $i++) {
        $quantite1 = 1 + ($i % 3);
        $quantite2 = 1 + ($i % 2);
        $total = $quantite1 * (int) $produits[0]['prix'] + $quantite2 * (int) $produits[1]['prix'];
        $commandeInsert->execute([
            ':client_id' => $clientDepart + ($i % 5000),
            ':utilisateur_id' => $utilisateurId,
            ':commande_le' => $dateDepart->modify('+' . ($i % 365) . ' days')->format('Y-m-d H:i:s'),
            ':statut' => $statuts[$i % count($statuts)],
            ':total' => $total,
        ]);
        $commandeId = (int) $pdo->lastInsertId();
        $ligneInsert->execute([':commande_id' => $commandeId, ':produit_id' => (int) $produits[0]['id'], ':quantite' => $quantite1, ':prix_unitaire' => (int) $produits[0]['prix']]);
        $ligneInsert->execute([':commande_id' => $commandeId, ':produit_id' => (int) $produits[1]['id'], ':quantite' => $quantite2, ':prix_unitaire' => (int) $produits[1]['prix']]);
    }
    $pdo->commit();

    $commandes = new CommandeRepository($pdo);
    $clients = new ClientLectureRepository($pdo);
    $scenarios = [
        'Recherche client de commande' => ['q' => 'Volume client 4999', 'tri' => 'date', 'ordre' => 'desc'],
        'Statut et dates' => ['statut' => 'payee', 'date_debut' => '2025-03-01', 'date_fin' => '2025-06-30', 'tri' => 'date', 'ordre' => 'desc'],
        'Tri par total décroissant' => ['tri' => 'total', 'ordre' => 'desc'],
    ];

    foreach ($scenarios as $nom => $criteres) {
        $debut = microtime(true);
        $total = $commandes->compter(null, $criteres);
        $lignes = $commandes->liste(1, 10, null, $criteres);
        $millisecondes = (microtime(true) - $debut) * 1000;
        printf("%s : %d résultat(s), %d ligne(s) chargée(s), %.2f ms\n", $nom, $total, count($lignes), $millisecondes);
    }

    foreach (['%' => 'pourcent', '_' => 'souligné'] as $joker => $nom) {
        printf("Recherche littérale %s : %d résultat(s)\n", $nom, $commandes->compter(null, ['q' => $joker]));
    }

    $debut = microtime(true);
    $totalClients = $clients->compter(['q' => 'Volume client 4999']);
    $pageClients = $clients->page(1, 10, ['q' => 'Volume client 4999', 'tri' => 'nom', 'ordre' => 'asc']);
    printf("Recherche clients : %d résultat(s), %d ligne(s) chargée(s), %.2f ms\n", $totalClients, count($pageClients), (microtime(true) - $debut) * 1000);

    echo "EXPLAIN QUERY PLAN — commandes payées, dates, tri total :\n";
    $criteresPlan = array_replace($scenarios['Statut et dates'], ['tri' => 'total', 'ordre' => 'desc']);
    foreach ($commandes->expliquerListe(null, $criteresPlan) as $etape) {
        printf("- %s\n", $etape['detail']);
    }
} finally {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    @unlink($copie);
}
