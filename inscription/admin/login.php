<?php
    require __DIR__ . '/../config/init.php';
    $isAdmin = true;
    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        if (!isset($_POST['csrf_token']) || !verify_csrf($_POST['csrf_token']))
        {
            $error = 'Jeton CSRF invalide.';
        }
        else
        {
            $user = trim((string)($_POST['username'] ?? ''));
            $pass = (string)($_POST['password'] ?? '');
        
            if ($user === '' || $pass === '' || !admin_login($user, $pass))
            {
                $error = 'Identifiants incorrects.';
            }
            else
            {
                header('Location: dashboard.php');
                exit;
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>Admin Login</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/cerulean/bootstrap.min.css" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    </head>
    <body class="bg-light">
        <?php require __DIR__ . '/../includes/navbar.php'; ?>
        <div class="container mt-5">
            <div class="card p-4">
                <h3>Connexion administrateur</h3>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>" />
                    <div class="mb-3">
                        <label class="form-label">Utilisateur</label>
                        <input class="form-control" name="username" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" name="password" required />
                    </div>
                    <button class="btn btn-primary">Se connecter</button>
                </form>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
