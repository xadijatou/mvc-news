<a class="back-link" href="index.php">&larr; Retour aux actualités</a>

<article class="article-full">
    <span class="badge"><?= htmlspecialchars($article['categorieLibelle']) ?></span>
    <h2><?= htmlspecialchars($article['titre']) ?></h2>
    <small>Publié le <?= date('d/m/Y à H:i', strtotime($article['dateCreation'])) ?></small>
    <p><?= nl2br(htmlspecialchars($article['contenu'])) ?></p>
</article>
