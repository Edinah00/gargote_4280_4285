<?php
// Le jeton doit exister même sur les pages sans formulaire
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$baseDeconnexion = rtrim(Flight::request()->base, '/');
?>
<?php if (!empty($_SESSION['utilisateur'])): ?>
    <form method="post" action="<?= $baseDeconnexion ?>/deconnexion">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
        <span>(<?= htmlspecialchars($_SESSION['utilisateur']['role']) ?>)</span>
        <button type="submit"><?= htmlspecialchars(tr('nav.logout'), ENT_QUOTES, 'UTF-8') ?></button>
    </form>
<?php endif; ?>
