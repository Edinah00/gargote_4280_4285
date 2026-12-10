<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titrePage ?? 'Gargote') ?> — Gestion de gargote</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($base ?? '') ?>/css/app.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= htmlspecialchars($base ?? '') ?>/">Gargote<span>.</span></a>
    <nav class="site-nav" aria-label="Navigation principale">
        <?php if (!empty($_SESSION['utilisateur'])): ?>
            <a href="<?= htmlspecialchars($base ?? '') ?>/clients">Clients</a>
            <span class="nav-user"><?= htmlspecialchars($_SESSION['utilisateur']['nom']) ?></span>
            <?php include __DIR__ . '/deconnexion.php'; ?>
        <?php else: ?>
            <a href="<?= htmlspecialchars($base ?? '') ?>/connexion">Se connecter</a>
            <a class="button button-small" href="<?= htmlspecialchars($base ?? '') ?>/inscription">S'inscrire</a>
        <?php endif; ?>
    </nav>
</header>
<main class="page-container">
    <section class="page-card">
