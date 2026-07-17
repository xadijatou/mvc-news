<?php
// ==========================================================
// ACTUALITÉS POLYTECHNICIENNES — Version simple (sans MVC)
// Tout est ici : connexion, requêtes, HTML
// ==========================================================

// --- Connexion à la base ---
$host   = 'localhost';
$dbname = 'mglsi_news';
$user   = 'root';
$pass   = '';

try {
    $db = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// --- Récupération de la catégorie choisie (filtre) ---
$catId = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

// --- Liste des catégories (pour le menu) ---
$categories = $db->query("SELECT * FROM Categorie ORDER BY id")->fetchAll();

// --- Nom de la catégorie actuelle (si filtre actif) ---
$categorieActuelle = null;
if ($catId) {
    $stmt = $db->prepare("SELECT * FROM Categorie WHERE id = ?");
    $stmt->execute([$catId]);
    $categorieActuelle = $stmt->fetch();
}

// --- Liste des articles (filtrée ou non) ---
if ($catId) {
    $stmt = $db->prepare(
        "SELECT a.*, c.libelle AS categorieLibelle
         FROM Article a
         JOIN Categorie c ON a.categorie = c.id
         WHERE a.categorie = ?
         ORDER BY a.dateCreation DESC"
    );
    $stmt->execute([$catId]);
} else {
    $stmt = $db->query(
        "SELECT a.*, c.libelle AS categorieLibelle
         FROM Article a
         JOIN Categorie c ON a.categorie = c.id
         ORDER BY a.dateCreation DESC"
    );
}
$articles = $stmt->fetchAll();

// --- Petite fonction pour raccourcir le texte affiché ---
function extrait($texte, $longueur = 260) {
    $texte = trim($texte);
    if (mb_strlen($texte) <= $longueur) {
        return htmlspecialchars($texte);
    }
    return htmlspecialchars(mb_substr($texte, 0, $longueur)) . '...';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Actualités Polytechniciennes</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <h1>ACTUALITÉS POLYTECHNICIENNES</h1>
</header>

<nav class="site-nav">
    <a href="index.php" class="<?= $catId === 0 ? 'active' : '' ?>">Accueil</a>
    <?php foreach ($categories as $cat): ?>
        <a href="index.php?cat=<?= $cat['id'] ?>" class="<?= $catId === (int)$cat['id'] ? 'active' : '' ?>">
            <?= htmlspecialchars($cat['libelle']) ?>
        </a>
    <?php endforeach; ?>
</nav>

<main class="content">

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

</main>

<footer class="site-footer">
    &copy; <?= date('Y') ?> Actualités Polytechniciennes
</footer>

</body>
</html>
