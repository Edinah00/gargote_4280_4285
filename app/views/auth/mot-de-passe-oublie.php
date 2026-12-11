<?php $titrePage = 'Mot de passe oublié'; include __DIR__ . '/../partiels/entete.php'; ?>
<h1>Mot de passe oublié</h1><p class="muted-copy">Saisissez l’adresse e-mail du compte. La réponse sera la même si aucun compte ne correspond.</p>
<form method="post" action="<?= htmlspecialchars($base) ?>/mot-de-passe-oublie"><input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>"><p><label for="email">Adresse e-mail</label><br><input type="email" id="email" name="email" maxlength="150" required autocomplete="email"></p><button type="submit">Préparer le lien</button></form>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
