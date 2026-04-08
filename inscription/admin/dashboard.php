<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    require __DIR__ . '/../config/init.php';
    require_admin();
    $isAdmin = true;

    $total = $db->query("SELECT COUNT(*) FROM inscriptions")->fetchColumn();
    $inscriptions = $db->query("SELECT  * FROM inscriptions")->fetchAll(PDO::FETCH_ASSOC);

    $sucre = $db->query("SELECT COUNT(*) FROM inscriptions WHERE apporte IS NOT NULL AND apporte LIKE '%sucre%'")->fetchColumn();
    $sale = $db->query("SELECT COUNT(*) FROM inscriptions WHERE apporte IS NOT NULL AND apporte LIKE '%sale%'")->fetchColumn();
    $boisson = $db->query("SELECT COUNT(*) FROM inscriptions WHERE apporte IS NOT NULL AND apporte LIKE '%boisson%'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Admin Dashboard</title>
    
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/cerulean/bootstrap.min.css" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
        
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>

    <body class="bg-light">
        <?php
            require __DIR__ . '/../includes/navbar.php';
        ?>
        
        <div class="container mt-5">
            <div class="card shadow p-4">
                <div class="position-relative mb-4">
                    <h2 class="text-center mb-0">Administration</h2>
                    <a class="btn btn-sm btn-outline-danger position-absolute end-0 top-0" href="logout.php" title="Se déconnecter"><i class="fas fa-sign-out-alt"></i> Se déconnecter</a>
                </div>

                <p class="mb-4 text-center"> Connecté en tant que
                    <strong> <?= htmlspecialchars($_SESSION['admin']) ?> </strong>
                </p>

                <p class="mb-3 text-center">
                    <strong>Nombre total d'inscrits : </strong> <?= $total ?>
                </p>

                <table class="table table-striped">
                    <tr>
                        <th class="text-center">Nom</th>
                        <th class="text-center">Prénom</th>
                        <th class="text-center">Autorisé</th>
                        <th class="text-center">Apporte</th>
                        <th class="text-center">Actions</th>
                    </tr>

                    <?php
                        foreach($inscriptions as $i):
                    ?>

                    <tr>
                        <td class="text-center"> <?= htmlspecialchars($i['nom']) ?> </td>
                        <td class="text-center"> <?= htmlspecialchars($i['prenom']) ?> </td>
                        <td class="text-center"> <?= $i['autorisation'] ? "Oui" : "Non" ?> </td>
                        <td class="text-center">
                            <?php
                                $ap = '';
                                
                                if (!empty($i['apporte']))
                                {
                                    $arr = json_decode($i['apporte'], true);
                                    if (is_array($arr)) $ap = implode(', ', $arr);
                                    else $ap = htmlspecialchars($i['apporte']);
                                }
                            ?>
                        
                            <?= htmlspecialchars($ap) ?>
                        </td>
                    
                        <td class="text-center">
                            <a class="btn btn-sm btn-outline-primary" href="modifier.php?id=<?= $i['id'] ?>" title="Modifier"><i class="fas fa-pen-to-square"></i></a>
                            <a class="btn btn-sm btn-outline-danger" href="supprimer.php?id=<?= $i['id'] ?>&csrf=<?= urlencode(csrf_token()) ?>" title="Supprimer"><i class="fas fa-trash-can"></i></a>
                        </td>
                    </tr>

                    <?php
                        endforeach;
                    ?>
                </table>

                <h4 class="mt-5 mb-4 text-center">Répartition des apports</h4>
                
                <div class="d-flex justify-content-center">
                    <canvas id="chart" style="max-width:700px;width:100%;"></canvas>
                </div>
            </div>
        </div>

        <script>
            new Chart(document.getElementById('chart'),
            {
                type: 'bar',
                data:
                {
                    labels: ['Sucré','Salé','Boisson'],
                    datasets:
                    [{
                        label: 'Nombre d\'enfants',
                        data: [<?= $sucre ?>, <?= $sale ?>, <?= $boisson ?>],
                        backgroundColor: ['#4e73df','#1cc88a','#36b9cc']
                    }]
                }
            });
        </script>
    </body>
</html>
