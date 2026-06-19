<?php
// views/client/formulaire-reservation.php
require_once '../../config/check_session.php';
require_once __DIR__ . '/../../controlleurs/package.php';
requireUserType('client');

$user = getCurrentUser();
$id_espace = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Récupérer les infos de l'espace
$espaceModel = new EspaceModels();
$espace = $espaceModel->find($id_espace);

$type = '';
$numero = '';
$prix = 0;

// RECHERCHE D'ABORD DANS LES CHAMBRES
$chambreModel = new ChambreModels();
$chambre = $chambreModel->findByEspace($id_espace);
if ($chambre && !is_array($chambre)) {
    $type = 'chambre';
    $numero = $chambre->numero;
    $prix = $chambre->prix;
}

// SI PAS TROUVÉ, RECHERCHE DANS LES SALLES
if (empty($type)) {
    $salleModel = new SalleModels();
    $salle = $salleModel->findByEspace($id_espace);
    if ($salle && !is_array($salle)) {
        $type = 'salle';
        $numero = $salle->numero;
        $prix = $salle->prix;
    }
}

// SI PAS TROUVÉ, RECHERCHE DANS LES TABLES
if (empty($type)) {
    $tableModel = new TableRestaurantModels();
    $table = $tableModel->findByEspace($id_espace);
    if ($table && !is_array($table)) {
        $type = 'table';
        $numero = $table->numero_table;
        $prix = 5000;
    }
}

// Vérification finale
if (empty($type)) {
    die("Espace non trouvé. ID: " . $id_espace);
}

// Récupérer les périodes déjà réservées
$periodesReservees = isset($_SESSION['periodes_reservees']) ? $_SESSION['periodes_reservees'] : [];
unset($_SESSION['periodes_reservees']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire de réservation - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <style>
        body { background: #f6eded; }
        .form-container { background: #1a1a1a; border-radius: 16px; padding: 30px; }
        .form-control, .form-select { background: #2d2d2d; border: 1px solid #3d3d3d; color: white; }
        .form-control:focus, .form-select:focus { border-color: #ff9800; box-shadow: none; }
        .btn-orange { background: #ff9800; color: black; font-weight: 600; }
        .btn-orange:hover { background: #e68900; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="mb-4">
        <a href="../../views/client/client.php" class="btn btn-black">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="form-container">
                    <h2 class="text-warning mb-4">Formulaire de réservation</h2>
                    
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>
                    
                    <?php if (!empty($periodesReservees)): ?>
                        <div class="alert alert-warning">
                            <strong>Périodes déjà réservées :</strong><br>
                            <?php foreach ($periodesReservees as $periode): ?>
                                - du <?php echo $periode['debut']; ?> au <?php echo $periode['fin']; ?><br>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card bg-dark text-white mb-4">
                        <div class="card-body">
                            <h5><?php echo ucfirst($type); ?> <?php echo htmlspecialchars($numero); ?></h5>
                            <p>Prix: <strong class="text-warning"><?php echo number_format($prix, 0, ',', ' '); ?> FCFA</strong> / nuit</p>
                        </div>
                    </div>
                    
                    <form action="../../controlleurs/reservationcontrollers/ReservationControllers.php?action=store" method="POST">
                        <input type="hidden" name="id_espace" value="<?php echo $id_espace; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label text-white">Client</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?>" disabled>
                            <input type="hidden" name="id_client" value="<?php echo $user['id']; ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Date d'arrivée</label>
                                <input type="date" name="date_arrive" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Date de départ</label>
                                <input type="date" name="date_depart" class="form-control" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            
                            <div class=" mb-3">
                                <label class="form-label text-white">Mode de paiement</label>
                                <select name="mode_paiement" class="form-select" required>
                                    <option value="">Sélectionner</option>
                                    <option value="cash">Espèces</option>
                                    <option value="orange_money">Orange Money</option>
                                    <option value="mobile_money">Mobile Money</option>
                                    <option value="carte_bancaire">Carte bancaire</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" class="btn btn-orange w-100">Valider la réservation</button>
                            <a href="../../views/client/client.php" class="btn btn-secondary w-100">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>