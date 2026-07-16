<?php
function extrait($texte, $longueur = 260) {
    $texte = trim($texte);
    if (mb_strlen($texte) <= $longueur) {
        return htmlspecialchars($texte);
    }
    return htmlspecialchars(mb_substr($texte, 0, $longueur)) . '...';
}
?>

<h2 class="page-title">
    <?= $categorieActuelle ? 'Actualités : ' . htmlspecialchars($categorieActuelle['libelle']) : 'Les dernières actualités' ?>
</h2>

<div class="article-list">
    <?php if (empty($articles)): ?>
        <p class="empty">Aucun article pour le moment.</p>
    <?php endif; ?>

    <?php foreach ($articles as $article): ?>
        <article class="article-card">
            <a href="article.php?id=<?= $article['id'] ?>" class="article-link">
                <h3><?= htmlspecialchars($article['titre']) ?></h3>
                <span class="badge"><?= htmlspecialchars($article['categorieLibelle']) ?></span>
                <p><?= extrait($article['contenu']) ?></p>
                <small><?= date('d/m/Y à H:i', strtotime($article['dateCreation'])) ?></small>
            </a>
        </article>
    <?php endforeach; ?>
</div>
