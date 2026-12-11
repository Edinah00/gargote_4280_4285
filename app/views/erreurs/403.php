<?php $titrePage = 'Accès refusé'; include __DIR__ . '/../partiels/entete.php'; ?>
<h1>Accès refusé</h1>
<p><?= htmlspecialchars($message ?? 'Votre rôle ne permet pas d’effectuer cette action.', ENT_QUOTES, 'UTF-8') ?></p>
<p><a class="button button-secondary" href="<?= htmlspecialchars($base ?? '', ENT_QUOTES, 'UTF-8') ?>/">Retour à l’accueil</a></p>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
