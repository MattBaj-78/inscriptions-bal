<?php
// Navbar réutilisable
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= $isAdmin ? '../' : '' ?>index.php">📝 Inscriptions</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $isAdmin ? '../' : '' ?>index.php">Formulaire</a>
                </li>
                <?php if (!empty($_SESSION['admin'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $isAdmin ? './' : 'admin/' ?>dashboard.php">Admin</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $isAdmin ? './' : 'admin/' ?>logout.php">Déconnexion (<?= htmlspecialchars($_SESSION['admin']) ?>)</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $isAdmin ? './' : 'admin/' ?>login.php">Admin</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
