<?php $e = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); $titrePage = 'Préférences'; include __DIR__ . '/../partiels/entete.php'; ?>
<p class="eyebrow">Compte</p><h1>Préférences</h1>
<p class="muted-copy">Choisissez la langue de navigation et les notifications du tableau de bord. Ces réglages sont conservés sur votre compte.</p>
<form method="post" action="<?= $e($base) ?>/preferences">
    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
    <p><label for="langue">Langue</label><br><select id="langue" name="langue"><option value="fr" <?= $preferences['langue'] === 'fr' ? 'selected' : '' ?>>Français</option><option value="mg" <?= $preferences['langue'] === 'mg' ? 'selected' : '' ?>>Malagasy</option></select></p>
    <p><label><input type="checkbox" name="notifications" value="1" <?= (int) $preferences['notifications'] === 1 ? 'checked' : '' ?>> Afficher les alertes opérationnelles</label></p>
    <button type="submit">Enregistrer les préférences</button>
</form>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
