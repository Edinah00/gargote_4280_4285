<?php
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$titrePage = 'Mon profil';
$profil = $profil ?? $utilisateur ?? [];
$base = $base ?? '';
include __DIR__ . '/../partiels/entete.php';
$filAriane = [['Accueil', $base . '/'], ['Profil', '']]; include __DIR__ . '/../partiels/fil_ariane.php';
?>
<div class="profile-heading profile-overview-heading">
    <div>
        <p class="eyebrow">Mon compte</p>
        <h1>Mon profil</h1>
        <p class="muted-copy">Consultez les informations associées à votre compte.</p>
    </div>
    <a class="button" href="<?= $e($base) ?>/profil/modifier">Modifier mon profil</a>
</div>

<?php if (!empty($flash)): ?>
    <p role="status"><?= $e($flash) ?></p>
<?php endif; ?>

<section class="profile-overview" aria-label="Informations du profil">
    <div class="profile-avatar" aria-hidden="true">
        <?= $e(mb_strtoupper(mb_substr((string) ($profil['nom_utilisateur'] ?? $profil['nom'] ?? 'U'), 0, 1))) ?>
    </div>
    <dl class="profile-details">
        <dt>Nom d’utilisateur</dt>
        <dd><?= $e($profil['nom_utilisateur'] ?? $profil['nom'] ?? 'Non renseigné') ?></dd>

        <dt>Adresse e-mail</dt>
        <dd><?= $e($profil['email'] ?? 'Non renseignée') ?></dd>
        <?php if (!empty($profil['email_en_attente'])): ?><dt>Nouvelle adresse en attente</dt><dd><?= $e($profil['email_en_attente']) ?> — confirmation requise</dd><?php endif; ?>

        <dt>Rôle</dt>
        <dd><span class="profile-role"><?= $e($profil['role'] ?? 'Utilisateur') ?></span></dd>
    </dl>
</section>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
