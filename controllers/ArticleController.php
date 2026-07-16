<?php
require_once __DIR__ . '/../models/Article.php';
require_once __DIR__ . '/../models/Categorie.php';

// ==========================================================
// Contrôleur Article : reçoit la requête, appelle les modèles,
// transmet les données aux vues
// ==========================================================

class ArticleController
{
    private Article $articleModel;
    private Categorie $categorieModel;

    public function __construct()
    {
        $this->articleModel   = new Article();
        $this->categorieModel = new Categorie();
    }

    /**
     * Page d'accueil : liste des articles (filtrée ou non par catégorie)
     */
    public function index(): void
    {
        $catId      = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
        $categories = $this->categorieModel->getAll();
        $articles   = $this->articleModel->getAll($catId ?: null);

        $categorieActuelle = null;
        if ($catId) {
            $categorieActuelle = $this->categorieModel->getById($catId);
        }

        // On transmet les variables à la vue
        $vue = __DIR__ . '/../views/home.php';
        require __DIR__ . '/../views/layout/render.php';
    }

    /**
     * Page de détail d'un article
     */
    public function show(): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $article = $this->articleModel->getById($id);

        if (!$article) {
            header('Location: index.php');
            exit;
        }

        $categories = $this->categorieModel->getAll();
        $catId      = (int)$article['categorie'];

        $vue = __DIR__ . '/../views/article.php';
        require __DIR__ . '/../views/layout/render.php';
    }
}
