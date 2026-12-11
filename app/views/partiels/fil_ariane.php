<?php if (!empty($filAriane)): ?>
<nav aria-label="Fil d'Ariane">
    <ol class="breadcrumb-list">
        <?php $dernierElement = count($filAriane) - 1; foreach (array_values($filAriane) as $index => $element): ?>
            <li>
                <?php if ($index === $dernierElement): ?>
                    <span aria-current="page"><?= htmlspecialchars((string) $element[0], ENT_QUOTES, 'UTF-8') ?></span>
                <?php else: ?>
                    <a href="<?= htmlspecialchars((string) $element[1], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $element[0], ENT_QUOTES, 'UTF-8') ?></a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
<?php endif; ?>
