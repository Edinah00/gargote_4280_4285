
<?php
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$titrePage = 'Accueil';
$produits = $produits ?? [];
include __DIR__ . '/partiels/entete.php';
?>
<section class="home-hero">
    <div class="home-hero-copy">
        <p class="eyebrow">Bienvenue chez nous</p>
        <h1>Les saveurs de la gargote</h1>
        <p class="lead">Découvrez nos plats et leurs prix. Une cuisine simple, généreuse et préparée avec soin.</p>
        <div class="welcome-actions">
            <?php if (empty($_SESSION['utilisateur'])): ?>
                <a class="button" href="<?= $e($base ?? '') ?>/connexion">Se connecter</a>
            <?php else: ?>
                <a class="button" href="<?= $e($base ?? '') ?>/commandes/nouveau">Passer une commande</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="home-hero-mark" aria-hidden="true"><span>Fait avec</span><strong>♥</strong><span>à la gargote</span></div>
</section>

<section class="menu-section" aria-labelledby="menu-heading">
    <div class="menu-section-heading">
        <div>
            <p class="eyebrow">À la carte</p>
            <h2 id="menu-heading">Nos plats</h2>
        </div>
        <p>Des recettes gourmandes à partager.</p>
    </div>

    <?php if (!$produits): ?>
        <div class="menu-empty-state">
            <span aria-hidden="true">🍽</span>
            <h3>La carte arrive bientôt</h3>
            <p>Nos plats seront affichés ici dès qu’ils seront disponibles.</p>
        </div>
    <?php else: ?>
        <div class="menu-grid">
            <?php foreach ($produits as $produit): ?>
                <article class="menu-card">
                    <div class="menu-card-icon" aria-hidden="true">🍲</div>
                    <div class="menu-card-body">
                        <h3><?= $e($produit['nom'] ?? 'Plat') ?></h3>
                        <p class="menu-category"><?= $e($produit['categorie'] ?? $produit['categorie_nom'] ?? 'À découvrir') ?></p>
                    </div>
                    <p class="menu-price"><?= number_format((int) ($produit['prix'] ?? 0), 0, ',', ' ') ?><span> Ar</span></p>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/partiels/pied.php'; ?>
