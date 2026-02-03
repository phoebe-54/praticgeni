<?php
// app/Views/layout.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title ?? 'Courses familiales') ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav a { margin-right: 10px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f2f2f2; }
        .errors { color: red; }
    </style>
</head>
<body>
<nav>
    <a href="/gestion_courses/public/?action=index">Historique</a>
    <a href="/gestion_courses/public/?action=create">Ajouter un achat</a>
</nav>
<hr>

<?= $content ?? '' ?>

</body>
</html>
