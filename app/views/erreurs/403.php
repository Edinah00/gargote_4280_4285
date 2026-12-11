<?php $titrePage = 'Accès refusé'; include __DIR__ . '/../partiels/entete.php'; ?>
<h1>Accès refusé</h1>
<p>Votre rôle ne permet pas d’effectuer cette action.</p>
<p><a class="button button-secondary" href="<?= htmlspecialchars($base) ?>/produits">Retour aux produits</a></p>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
