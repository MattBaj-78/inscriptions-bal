<?php
require __DIR__ . '/../config/init.php';
require_admin();
$isAdmin = true;

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $db->prepare("SELECT * FROM inscriptions WHERE id = ?");
$stmt->execute([$id]);
$inscrit = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$inscrit) {
    echo "Inscription introuvable.";
    exit;
}
$apportes = $inscrit['apporte'] ? json_decode($inscrit['apporte'], true) : [];
if (!is_array($apportes)) $apportes = [];
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Modifier inscription</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/cerulean/bootstrap.min.css" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    </head>

    <body class="bg-light">
        <?php require __DIR__ . '/../includes/navbar.php'; ?>
        <div class="container mt-5">
            <div class="card shadow p-4">
                <h3>Modifier inscription</h3>

                <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?= $inscrit['id'] ?>" />
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>" />
                    <input class="form-control mb-3" type="text" name="nom" value="<?= htmlspecialchars($inscrit['nom']) ?>" required />
                    <input class="form-control mb-3" type="text" name="prenom" value="<?= htmlspecialchars($inscrit['prenom']) ?>" required />
                    <input class="form-control mb-3" type="email" name="email_parent" value="<?= htmlspecialchars($inscrit['email_parent']) ?>" required />

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="autorisation" <?= $inscrit['autorisation'] ? 'checked' : '' ?> />
                        <label class="form-check-label">Autorisé à rentrer seul</label>
                    </div>

                    <label>Apporte :</label>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="apporte[]" value="sucre" <?= in_array('sucre', $apportes) ? 'checked' : '' ?> />
                        <label class="form-check-label">Sucré</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="apporte[]" value="sale" <?= in_array('sale', $apportes) ? 'checked' : '' ?> />
                        <label class="form-check-label">Salé</label>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="apporte[]" value="boisson" <?= in_array('boisson', $apportes) ? 'checked' : '' ?> />
                        <label class="form-check-label">Boisson</label>
                    </div>

                    <button class="btn btn-primary w-100">Mettre à jour</button>
                </form>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
