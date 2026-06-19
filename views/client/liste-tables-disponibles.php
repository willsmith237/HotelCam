<?php
// views/tables/liste-tables-disponibles.php
require_once '../../config/check_session.php';
require_once __DIR__ . '/../../controlleurs/package.php';

$tableModel = new TableRestaurantModels();
$tables = $tableModel->getAllAvailableTablesWithHotel();

// Grouper par hôtel
$tablesParHotel = [];
foreach ($tables as $table) {
    $tablesParHotel[$table->nom_hotel][] = $table;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tables disponibles - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <style>
        body { background: #0d0d0d; }
        .card-table { background: #1a1a1a; border: 1px solid #2d2d2d; transition: transform 0.3s; }
        .card-table:hover { transform: translateY(-5px); border-color: #ff9800; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h1 class="text-warning mb-4">🍽️ Toutes les tables disponibles</h1>
        
        <?php if (count($tablesParHotel) > 0): ?>
            <?php foreach ($tablesParHotel as $nomHotel => $tablesHotel): ?>
                <div class="card bg-dark text-white mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h3 class="mb-0">🏨 <?php echo htmlspecialchars($nomHotel); ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($tablesHotel as $table): ?>
                                <div class="col-md-3 mb-3">
                                    <div class="card card-table h-100">
                                        <div class="card-body text-center">
                                            <i class="bi bi-table display-1 text-warning"></i>
                                            <h4 class="card-title text-warning mt-2">
                                                Table n°<?php echo htmlspecialchars($table->numero_table); ?>
                                            </h4>
                                            <p class="card-text text-white">
                                                <strong>📍 Ville:</strong> <?php echo htmlspecialchars($table->ville); ?><br>
                                                <strong>⭐ Étoiles:</strong> <?php echo htmlspecialchars($table->nombre_etoile); ?>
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
            <div class="alert alert-warning">Aucune table disponible pour le moment.</div>
        <?php endif; ?>
    </div>
</body>
</html>