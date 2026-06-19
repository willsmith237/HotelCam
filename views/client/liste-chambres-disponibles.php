<?php
// views/chambres/liste-chambres-disponibles.php
require_once '../../config/check_session.php';
require_once __DIR__ . '/../../controlleurs/package.php';

$chambreModel = new ChambreModels();
$chambres = $chambreModel->getAllAvailableChambresWithHotel();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Chambres disponibles</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1 class="text-warning mb-4">🏠 Toutes les chambres disponibles</h1>
        
        <?php if ($chambres && count($chambres) > 0): ?>
            <div class="row">
                <?php foreach ($chambres as $chambre): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title text-warning">
                                    Chambre <?php echo htmlspecialchars($chambre->numero); ?>
                                </h5>
                                <p class="card-text">
                                    <strong>🏨 Hôtel:</strong> <?php echo htmlspecialchars($chambre->nom_hotel); ?><br>
                                    <strong>📍 Ville:</strong> <?php echo htmlspecialchars($chambre->ville); ?><br>
                                    <strong>⭐ Étoiles:</strong> <?php echo htmlspecialchars($chambre->nombre_etoile); ?><br>
                                    <strong>🛏️ Type:</strong> <?php echo htmlspecialchars($chambre->type_chambre); ?><br>
                                    <strong>💰 Prix:</strong> <?php echo number_format($chambre->prix, 0, ',', ' '); ?> FCFA<br>
                                    <strong>📌 Statut:</strong> <span class="badge bg-success">Disponible</span>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Aucune chambre disponible pour le moment.</div>
        <?php endif; ?>
    </div>
</body>
</html>