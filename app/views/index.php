<?php $titrePage = 'Accueil'; include __DIR__ . '/partiels/entete.php'; ?>
<h1>Gestion de gargote</h1>
<p><a class="button" href="<?= htmlspecialchars($base ?? '') ?>/connexion">Se connecter</a></p>
<p><a class="button button-secondary" href="<?= htmlspecialchars($base ?? '') ?>/inscription">S'inscrire</a></p>
<?php include __DIR__ . '/partiels/pied.php'; ?>
