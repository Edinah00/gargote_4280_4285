<?php $titrePage = 'Vérification de l’e-mail'; include __DIR__ . '/../partiels/entete.php'; ?>
<h1>Vérifier votre adresse e-mail</h1><p class="muted-copy">Un compte nouvellement créé reste limité jusqu’à la confirmation. Lors d’un changement d’adresse, l’adresse actuelle reste active jusque-là. En mode démonstration, le lien est enregistré dans <code>var/outbox/</code>.</p>
<form method="post" action="<?= htmlspecialchars($base) ?>/email-verification/renvoyer"><input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>"><button type="submit">Renvoyer le lien</button></form>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
