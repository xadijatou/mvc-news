ACTUALITÉS POLYTECHNICIENNES — Architecture MVC
==================================================

ARBORESCENCE
-------------
mvc/
│
├── config/
│   └── Database.php          -> connexion PDO (singleton)
│
├── models/                    ===== M : accès aux données =====
│   ├── Article.php            -> getAll(), getById(), create(), update(), delete()
│   └── Categorie.php          -> getAll(), getById()
│
├── controllers/                ===== C : logique applicative =====
│   └── ArticleController.php  -> index() (liste), show() (détail)
│
├── views/                      ===== V : affichage =====
│   ├── layout/
│   │   ├── render.php         -> assemble header + nav + vue + footer
│   │   ├── header.php
│   │   ├── nav.php
│   │   └── footer.php
│   ├── home.php               -> liste des articles
│   └── article.php            -> détail d'un article
│
├── public/                     ===== Dossier accessible depuis le navigateur =====
│   ├── index.php               -> point d'entrée (liste)
│   ├── article.php             -> point d'entrée (détail)
│   └── style.css
│
└── mglsi_news.sql

PRINCIPE
---------
1. Le navigateur appelle un fichier dans public/ (ex: index.php)
2. Ce fichier crée le Contrôleur et appelle une méthode (index() ou show())
3. Le Contrôleur demande les données aux Modèles (Article, Categorie)
4. Le Contrôleur transmet ces données à une Vue (views/home.php ou article.php)
5. La Vue est injectée dans le layout commun (header/nav/footer)

Chaque couche a un rôle unique :
- Les Modèles ne connaissent que la base de données (SQL)
- Les Vues ne connaissent que l'affichage (HTML)
- Les Contrôleurs font le lien entre les deux, sans SQL ni HTML

MISE EN ROUTE (identique à avant)
-----------------------------------
1) Importer mglsi_news.sql dans phpMyAdmin
2) Placer le dossier "public" comme racine de votre site, OU copier
   tout le dossier "mvc" dans htdocs et pointer votre navigateur vers :

       http://localhost/mvc/public/index.php

   (Le dossier public/ est le seul dossier destiné à être accessible
   depuis le web ; config/, models/, controllers/, views/ restent
   "en coulisses", ce qui est une bonne pratique de sécurité.)

3) Si la connexion à la base échoue, modifiez config/Database.php
   (identifiants $user / $pass), comme précédemment.

POUR ALLER PLUS LOIN
-----------------------
Le modèle Article contient déjà create(), update() et delete() :
il est prêt pour ajouter un formulaire d'ajout/modification/suppression
d'articles si vous souhaitez enrichir la présentation.
