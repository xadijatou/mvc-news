<?php
// ==========================================================
// ACTUALITÉS POLYTECHNICIENNES — Version simple (sans MVC)
// Page de détail d'un article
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

// --- Récupération de l'article demandé ---
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $db->prepare(
    "SELECT a.*, c.libelle AS categorieLibelle
     FROM Article a
     JOIN Categorie c ON a.categorie = c.id
     WHERE a.id = ?"
);
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article) {
    header('Location: index.php');
    exit;
}

// --- Catégories (pour le menu) et catégorie courante (pour surligner le menu) ---
$categories = $db->query("SELECT * FROM Categorie ORDER BY id")->fetchAll();
$catId      = (int)$article['categorie'];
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

    <a class="back-link" href="index.php">&larr; Retour aux actualités</a>

    <article class="article-full">
        <span class="badge"><?= htmlspecialchars($article['categorieLibelle']) ?></span>
        <h2><?= htmlspecialchars($article['titre']) ?></h2>
        <small>Publié le <?= date('d/m/Y à H:i', strtotime($article['dateCreation'])) ?></small>
        <p><?= nl2br(htmlspecialchars($article['contenu'])) ?></p>
    </article>

</main>

<footer class="site-footer">
    &copy; <?= date('Y') ?> Actualités Polytechniciennes
</footer>

</body>
</html>
