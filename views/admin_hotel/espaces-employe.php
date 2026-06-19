<?php
// views/employe/espaces-employe.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';

requireUserType('admin');
//requireUserType('employe');

$user = getCurrentUser();
$id_hotel = $user['id_hotel'];

$espaceModel = new EspaceModels();
$espaces = $espaceModel->findDisponiblesByHotel($id_hotel);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des espaces - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <style>
        body { background: #0d0d0d; }
        .table-custom { background: #1a1a1a; color: white; }
        .table-custom th { background: #2d2d2d; }
    </style>
</head>
<body>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-white"><i class="bi bi-door-open text-warning"></i> Gestion des espaces</h2>
        <div>
            <a href="ajouter-chambre.php" class="btn btn-warning me-2"><i class="bi bi-plus-circle"></i> Chambre</a>
            <a href="ajouter-salle.php" class="btn btn-warning me-2"><i class="bi bi-plus-circle"></i> Salle</a>
            <a href="ajouter-table.php" class="btn btn-warning"><i class="bi bi-plus-circle"></i> Table</a>
        </div>
    </div>
    
    <div class="card bg-dark text-white">
        <div class="card-body p-0">
            <table class="table table-custom mb-0">
                <thead><tr><th>ID</th><th>Type</th><th>Numéro</th><th>Prix</th><th>Statut</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($espaces as $e): 
                        $type = $e->id_chambre ? 'Chambre' : ($e->id_salle ? 'Salle' : 'Table');
                        $numero = $e->chambre_numero ?? ($e->salle_numero ?? $e->numero_table);
                        $prix = $e->chambre_prix ?? ($e->salle_prix ?? 5000);
                    ?>
                    <tr><td><?php echo $e->id_espace; ?></td><td><?php echo $type; ?></td><td><?php echo $numero; ?></td><td><?php echo number_format($prix, 0, ',', ' '); ?> FCFA</td>
                    <td><span class="badge bg-success"><?php echo $e->statut; ?></span></td>
                    <td><a href="modifier-espace.php?id=<?php echo $e->id_espace; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>