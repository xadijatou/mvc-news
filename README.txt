ACTUALITÉS POLYTECHNICIENNES — Version simple (sans MVC)
===========================================================

DIFFÉRENCE AVEC LA VERSION MVC
-------------------------------
Ici, tout est regroupé dans 2 fichiers seulement :

- index.php    -> connexion BDD + requêtes SQL + affichage HTML
                  (page d'accueil, liste des articles, filtre par catégorie)
- article.php  -> connexion BDD + requête SQL + affichage HTML
                  (page de détail d'un article)

Pas de dossiers config/, models/, controllers/, views/ :
chaque page fait tout elle-même, du haut en bas (connexion → requête → HTML).
C'est moins "propre" niveau organisation, mais plus facile à suivre
d'un seul coup d'œil quand on démarre.

MISE EN ROUTE
--------------
1) Importer mglsi_news.sql dans phpMyAdmin
2) Placer index.php, article.php et style.css dans le même dossier
   (par exemple htdocs/mvc-simple/), puis ouvrir :

       http://localhost/mvc-simple/index.php

3) Si la connexion échoue, modifier les identifiants $user / $pass
   en haut de index.php ET de article.php (ils sont dupliqués ici,
   contrairement à la version MVC où Database.php centralise tout).

NOTE
-----
Le fonctionnement (liste, filtre par catégorie, détail d'un article)
est strictement identique à la version MVC. Seule l'organisation
du code change.
