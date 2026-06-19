<?php
// views/admin_hotel/liste-chambres.php
require_once '../../config/check_session.php';
requireUserType('admin');

$user = getCurrentUser();
$id_hotel = $user['id_hotel'];

$chambreModel = new ChambreModels();
$chambres = $chambreModel->findChambresByHotel($id_hotel);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des chambres - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
</head>
<body class="bg-dark">
    <div class="container mt-4">
        <div class="card bg-dark text-white">
            <div class="card-header bg-warning text-dark">
                <h4>Chambres de l'hôtel: <?php echo htmlspecialchars($user['nom_hotel']); ?></h4>
            </div>
            <div class="card-body">
                <table class="table table-dark">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Numéro</th>
                            <th>Type</th>
                            <th>Prix (FCFA)</th>
                            <th>Statut espace</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($chambres && count($chambres) > 0): ?>
                            <?php foreach ($chambres as $chambre): ?>
                                <tr>
                                    <td><?php echo $chambre->id_chambre; ?></td>
                                    <td><?php echo htmlspecialchars($chambre->numero); ?></td>
                                    <td><?php echo htmlspecialchars($chambre->type_chambre); ?></td>
                                    <td><?php echo number_format($chambre->prix, 0, ',', ' '); ?></td>
                                    <td>
                                        <?php if ($chambre->espace_statut == 'disponible'): ?>
                                            <span class="badge bg-success">Disponible</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Occupé</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="modifier-chambre.php?id=<?php echo $chambre->id_chambre; ?>" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Aucune chambre trouvée</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>