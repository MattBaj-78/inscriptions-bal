<?php
require __DIR__ . '/config/init.php';
$isAdmin = false;
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>Merci</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/cerulean/bootstrap.min.css" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    </head>
    <body class="bg-light">
        <?php require __DIR__ . '/includes/navbar.php'; ?>
        <div class="container mt-5">
            <div class="card p-4">
                <h3>Merci !</h3>
                <p>Votre inscription a bien été prise en compte.</p>
                <a class="btn btn-primary" href="index.php">Retour</a>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
