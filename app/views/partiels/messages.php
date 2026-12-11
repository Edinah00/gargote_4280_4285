<?php
$messageSucces = $_SESSION['flash'] ?? null;
$messageErreur = $_SESSION['erreur'] ?? null;
unset($_SESSION['flash'], $_SESSION['erreur']);
?>
<?php if ($messageSucces !== null && $messageSucces !== ''): ?>
    <div class="message message-succes" role="status"><span aria-hidden="true">✓</span> Succès : <?= htmlspecialchars((string) $messageSucces, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if ($messageErreur !== null && $messageErreur !== ''): ?>
    <div class="message message-erreur" role="alert"><span aria-hidden="true">!</span> Erreur : <?= htmlspecialchars((string) $messageErreur, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
