<?php $titrePage = $titreFormulaire; include __DIR__ . '/../partiels/entete.php'; ?>
<?php $filAriane = [['Accueil', $base . '/'], ['Produits', $base . '/produits'], [$id === null ? 'Nouveau produit' : 'Modifier ' . $old['nom'], '']]; include __DIR__ . '/../partiels/fil_ariane.php'; ?>
<p><a class="button button-secondary" href="<?= htmlspecialchars($base) ?>/produits">&larr; Retour aux produits</a></p>
<h1><?= htmlspecialchars($titreFormulaire, ENT_QUOTES, 'UTF-8') ?></h1>

<form method="post" action="<?= htmlspecialchars($base) ?>/produits<?= $id !== null ? '/' . (int) $id : '' ?>">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
    <?php if ($id === null): ?><input type="hidden" name="idempotence" value="<?= htmlspecialchars($idempotence, ENT_QUOTES, 'UTF-8') ?>"><?php endif; ?>

    <p>
        <label for="nom">Nom du produit</label><br>
        <input type="text" id="nom" name="nom" maxlength="100" required value="<?= htmlspecialchars($old['nom'], ENT_QUOTES, 'UTF-8') ?>"<?= isset($errors['nom']) ? ' aria-invalid="true" aria-describedby="nom-error"' : '' ?>>
        <?php if (isset($errors['nom'])): ?><br><small class="erreur-champ" id="nom-error" role="alert"><?= htmlspecialchars($errors['nom'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
    </p>

    <p>
        <label for="prix">Prix (Ar)</label><br>
        <input type="number" id="prix" name="prix" min="0" step="1" required value="<?= htmlspecialchars($old['prix'], ENT_QUOTES, 'UTF-8') ?>"<?= isset($errors['prix']) ? ' aria-invalid="true" aria-describedby="prix-error"' : '' ?>>
        <?php if (isset($errors['prix'])): ?><br><small class="erreur-champ" id="prix-error" role="alert"><?= htmlspecialchars($errors['prix'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
    </p>

    <p>
        <label for="stock">Stock</label><br>
        <input type="number" id="stock" name="stock" min="0" step="1" required value="<?= htmlspecialchars($old['stock'], ENT_QUOTES, 'UTF-8') ?>"<?= isset($errors['stock']) ? ' aria-invalid="true" aria-describedby="stock-error"' : '' ?>>
        <?php if (isset($errors['stock'])): ?><br><small class="erreur-champ" id="stock-error" role="alert"><?= htmlspecialchars($errors['stock'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
    </p>

    <p>
        <label for="categorie_id">Catégorie</label><br>
        <?php $categorieSelectionExiste = false; foreach ($categories as $categorieExistante) { if ((string) $categorieExistante['id'] === $old['categorie_id']) { $categorieSelectionExiste = true; break; } } ?>
        <select id="categorie_id" name="categorie_id" required<?= isset($errors['categorie_id']) ? ' aria-invalid="true" aria-describedby="categorie_id-error"' : '' ?>>
            <option value="">Choisir une catégorie</option>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie['id'] ?>" <?= (string) $categorie['id'] === $old['categorie_id'] ? 'selected' : '' ?>><?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
            <?php if ($old['categorie_id'] !== '' && !$categorieSelectionExiste): ?><option value="<?= htmlspecialchars($old['categorie_id'], ENT_QUOTES, 'UTF-8') ?>" selected>Catégorie indisponible (valeur conservée)</option><?php endif; ?>
        </select>
        <?php if (isset($errors['categorie_id'])): ?><br><small class="erreur-champ" id="categorie_id-error" role="alert"><?= htmlspecialchars($errors['categorie_id'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
    </p>

    <p>
        <label for="disponible">Disponibilité</label><br>
        <select id="disponible" name="disponible" required<?= isset($errors['disponible']) ? ' aria-invalid="true" aria-describedby="disponible-error"' : '' ?>>
            <option value="1" <?= $old['disponible'] === '1' ? 'selected' : '' ?>>Disponible</option>
            <option value="0" <?= $old['disponible'] === '0' ? 'selected' : '' ?>>Indisponible</option>
        </select>
        <?php if (isset($errors['disponible'])): ?><br><small class="erreur-champ" id="disponible-error" role="alert"><?= htmlspecialchars($errors['disponible'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
    </p>

    <button type="submit"><?= $id === null ? 'Créer le produit' : 'Enregistrer les modifications' ?></button>
</form>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
