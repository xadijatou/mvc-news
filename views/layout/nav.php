<nav class="site-nav">
    <a href="index.php" class="<?= ($catId ?? 0) === 0 ? 'active' : '' ?>">Accueil</a>
    <?php foreach ($categories as $cat): ?>
        <a href="index.php?cat=<?= $cat['id'] ?>" class="<?= ($catId ?? 0) === (int)$cat['id'] ? 'active' : '' ?>">
            <?= htmlspecialchars($cat['libelle']) ?>
        </a>
    <?php endforeach; ?>
</nav>
