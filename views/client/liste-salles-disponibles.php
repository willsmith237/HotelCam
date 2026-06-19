<?php
// views/salles/liste-salles-disponibles.php
require_once '../../config/check_session.php';
require_once __DIR__ . '/../../controlleurs/package.php';

$salleModel = new SalleModels();
$salles = $salleModel->getAllAvailableSallesWithHotel();

// Grouper par hôtel
$sallesParHotel = [];
foreach ($salles as $salle) {
    $sallesParHotel[$salle->nom_hotel][] = $salle;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Salles disponibles - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <style>
        body { background: #0d0d0d; }
        .card-salle { background: #1a1a1a; border: 1px solid #2d2d2d; transition: transform 0.3s; }
        .card-salle:hover { transform: translateY(-5px); border-color: #ff9800; }
        .badge-categorie { background: #ff9800; color: black; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h1 class="text-warning mb-4">📊 Toutes les salles disponibles</h1>
        
        <?php if (count($sallesParHotel) > 0): ?>
            <?php foreach ($sallesParHotel as $nomHotel => $sallesHotel): ?>
                <div class="card bg-dark text-white mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h3 class="mb-0">🏨 <?php echo htmlspecialchars($nomHotel); ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($sallesHotel as $salle): ?>
                                <div class="col-md-4 mb-3">
                                    <div class="card card-salle h-100">
                                        <div class="card-body">
                                            <h5 class="card-title text-warning">
                                                Salle <?php echo htmlspecialchars($salle->numero); ?>
                                            </h5>
                                            <p class="card-text text-white">
                                                <strong>📋 Type:</strong> <?php echo htmlspecialchars($salle->type_salle); ?><br>
                                                <strong>🏷️ Catégorie:</strong> 
                                                <span class="badge badge-categorie"><?php echo htmlspecialchars($salle->categorie); ?></span><br>
                                                <strong>💰 Prix:</strong> <?php echo number_format($salle->prix, 0, ',', ' '); ?> FCFA<br>
                                                <strong>📍 Ville:</strong> <?php echo htmlspecialchars($salle->ville); ?><br>
                                                <strong>⭐ Étoiles:</strong> <?php echo htmlspecialchars($salle->nombre_etoile); ?>
                                            </p>
                                            <button class="btn btn-warning btn-sm w-100">Réserver</button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-warning">Aucune salle disponible pour le moment.</div>
        <?php endif; ?>
    </div>
</body>
</html>