<?php
// ==========================================================
// Ce fichier assemble le layout complet autour de la vue demandée
// $vue, $categories, $catId (et autres variables) sont déjà définies
// par le contrôleur qui a inclus ce fichier
// ==========================================================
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

<?php require __DIR__ . '/header.php'; ?>
<?php require __DIR__ . '/nav.php'; ?>

<main class="content">
    <?php require $vue; ?>
</main>

<?php require __DIR__ . '/footer.php'; ?>

</body>
</html>
