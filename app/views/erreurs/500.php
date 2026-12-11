<?php $titrePage = 'Erreur interne'; include __DIR__ . '/../partiels/entete.php'; ?>
<h1>Une erreur est survenue</h1>
<p>Nous ne pouvons pas traiter votre demande pour le moment. Veuillez réessayer plus tard.</p>
<p><a class="button" href="<?= htmlspecialchars($base ?? '', ENT_QUOTES, 'UTF-8') ?>/">Retour à l’accueil</a></p>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
