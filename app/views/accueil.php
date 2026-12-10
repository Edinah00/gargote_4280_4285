
<?php $titrePage = 'Accueil'; include __DIR__ . '/partiels/entete.php'; ?>
<div class="welcome">
    <p class="eyebrow">Bienvenue</p>
    <h1>La gestion de votre gargote, simplement.</h1>
    <p class="lead">Connectez-vous pour gérer les clients et l’activité de la gargote.</p>
    <div class="welcome-actions">
        <a class="button" href="<?= htmlspecialchars($base) ?>/connexion">Se connecter</a>
        <a class="button button-secondary" href="<?= htmlspecialchars($base) ?>/inscription">Créer un compte</a>
    </div>
</div>
<?php include __DIR__ . '/partiels/pied.php'; ?>
