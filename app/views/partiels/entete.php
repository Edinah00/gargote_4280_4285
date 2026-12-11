<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titrePage ?? 'Gargote') ?> — Gestion de gargote</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($base ?? '') ?>/css/app.css">
    <script src="<?= htmlspecialchars($base ?? '') ?>/js/app.js" defer></script>
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= htmlspecialchars($base ?? '') ?>/">Gargote<span>.</span></a>
    <input class="mobile-menu-toggle" type="checkbox" id="menu-mobile">
    <label class="mobile-menu-button" for="menu-mobile"><span>Menu</span><span aria-hidden="true">☰</span></label>
    <nav class="site-nav" id="navigation-principale" aria-label="Navigation principale">
        <?php if (!empty($_SESSION['utilisateur'])): ?>
            <a href="<?= htmlspecialchars($base ?? '') ?>/clients">Clients</a>
            <a href="<?= htmlspecialchars($base ?? '') ?>/commandes">Commandes</a>
            <?php $roleConnecte = mb_strtolower(trim((string) ($_SESSION['utilisateur']['role'] ?? ''))); ?>
            <a href="<?= htmlspecialchars($base ?? '') ?>/produits">Voir les plats</a>
            <?php if (in_array($roleConnecte, ['gestionnaire', 'administrateur'], true)): ?>
                <a href="<?= htmlspecialchars($base ?? '') ?>/tableau-de-bord">Tableau de bord</a>
            <?php endif; ?>
            <?php if ($roleConnecte === 'gestionnaire'): ?>
                <a href="<?= htmlspecialchars($base ?? '') ?>/produits">Gérer les plats</a>
            <?php endif; ?>
            <?php if ($roleConnecte === 'administrateur'): ?>
                <a href="<?= htmlspecialchars($base ?? '') ?>/utilisateurs">Utilisateurs</a>
            <?php endif; ?>
            <a href="<?= htmlspecialchars($base ?? '') ?>/profil">Mon profil</a>
            <span class="nav-user"><?= htmlspecialchars($_SESSION['utilisateur']['nom']) ?></span>
            <?php include __DIR__ . '/deconnexion.php'; ?>
        <?php else: ?>
            <a href="<?= htmlspecialchars($base ?? '') ?>/connexion">Se connecter</a>
            <a class="button button-small" href="<?= htmlspecialchars($base ?? '') ?>/inscription">S'inscrire</a>
        <?php endif; ?>
    </nav>
</header><main class="page-container">
    <section class="page-card">
        <?php include __DIR__ . '/messages.php'; ?>
