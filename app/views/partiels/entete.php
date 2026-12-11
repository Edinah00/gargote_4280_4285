<!DOCTYPE html>
<html lang="<?= ($_SESSION['langue'] ?? 'fr') === 'mg' ? 'mg' : 'fr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (($titrePage ?? '') === 'Nouveau mot de passe'): ?><meta name="referrer" content="no-referrer"><?php endif; ?>
    <title><?= htmlspecialchars($titrePage ?? 'Gargote') ?> — Gestion de gargote</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($base ?? '') ?>/css/app.css">
    <script src="<?= htmlspecialchars($base ?? '') ?>/js/app.js" defer></script>
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= htmlspecialchars($base ?? '') ?>/">Gargote<span>.</span></a>
    <nav class="site-nav" aria-label="Navigation principale">
        <?php if (!empty($_SESSION['utilisateur'])): ?>
            <a href="<?= htmlspecialchars($base ?? '') ?>/clients"><?= htmlspecialchars(tr('nav.clients'), ENT_QUOTES, 'UTF-8') ?></a>
            <a href="<?= htmlspecialchars($base ?? '') ?>/commandes"><?= htmlspecialchars(tr('nav.orders'), ENT_QUOTES, 'UTF-8') ?></a>
            <?php $roleConnecte = mb_strtolower(trim((string) ($_SESSION['utilisateur']['role'] ?? ''))); ?>
            <a href="<?= htmlspecialchars($base ?? '') ?>/produits"><?= htmlspecialchars(tr('nav.foods'), ENT_QUOTES, 'UTF-8') ?></a>
            <?php if (in_array($roleConnecte, ['gestionnaire', 'administrateur'], true)): ?>
                <a href="<?= htmlspecialchars($base ?? '') ?>/tableau-de-bord"><?= htmlspecialchars(tr('nav.dashboard'), ENT_QUOTES, 'UTF-8') ?></a>
            <?php endif; ?>
            <?php if ($roleConnecte === 'gestionnaire'): ?>
                <a href="<?= htmlspecialchars($base ?? '') ?>/produits"><?= htmlspecialchars(tr('nav.manage_foods'), ENT_QUOTES, 'UTF-8') ?></a>
            <?php endif; ?>
            <?php if ($roleConnecte === 'administrateur'): ?>
                <a href="<?= htmlspecialchars($base ?? '') ?>/utilisateurs"><?= htmlspecialchars(tr('nav.users'), ENT_QUOTES, 'UTF-8') ?></a>
                <a href="<?= htmlspecialchars($base ?? '') ?>/admin/journal"><?= htmlspecialchars(tr('nav.journal'), ENT_QUOTES, 'UTF-8') ?></a>
            <?php endif; ?>
            <a href="<?= htmlspecialchars($base ?? '') ?>/profil"><?= htmlspecialchars(tr('nav.profile'), ENT_QUOTES, 'UTF-8') ?></a>
            <a href="<?= htmlspecialchars($base ?? '') ?>/preferences"><?= htmlspecialchars(tr('nav.preferences'), ENT_QUOTES, 'UTF-8') ?></a>
            <span class="nav-user"><?= htmlspecialchars($_SESSION['utilisateur']['nom']) ?></span>
            <?php include __DIR__ . '/deconnexion.php'; ?>
        <?php else: ?>
            <a href="<?= htmlspecialchars($base ?? '') ?>/connexion"><?= htmlspecialchars(tr('nav.login'), ENT_QUOTES, 'UTF-8') ?></a>
            <a class="button button-small" href="<?= htmlspecialchars($base ?? '') ?>/inscription"><?= htmlspecialchars(tr('nav.register'), ENT_QUOTES, 'UTF-8') ?></a>
        <?php endif; ?>
    </nav>
</header><main class="page-container">
    <section class="page-card">
        <?php include __DIR__ . '/messages.php'; ?>
