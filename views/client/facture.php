<?php
// views/client/facture.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';
requireUserType('client');

$user = getCurrentUser();
$id_reservation = isset($_GET['id']) ? intval($_GET['id']) : 0;

$reservationModel = new ReservationModels();
$reservation = $reservationModel->find($id_reservation);

if (!$reservation || $reservation->id_client != $user['id']) {
    header('Location: mes-reservations.php');
    exit;
}

$ligneModel = new LigneReservationModels();
$lignes = $ligneModel->findByReservation($id_reservation);

$total = 0;
$espaces = [];
foreach ($lignes as $ligne) {
    if ($ligne->chambre_numero) {
        $espaces[] = "Chambre n°" . $ligne->chambre_numero . " (" . $ligne->type_chambre . ")";
    } elseif ($ligne->salle_numero) {
        $espaces[] = "Salle n°" . $ligne->salle_numero . " (" . $ligne->type_salle . ")";
    } elseif ($ligne->numero_table) {
        $espaces[] = "Table n°" . $ligne->numero_table;
    }
    $total += $ligne->prix_total;
}

$hotelNom = '';
$hotelModel = new HotelModels();
foreach ($lignes as $ligne) {
    if ($ligne->id_hotel) {
        $hotel = $hotelModel->find($ligne->id_hotel);
        if ($hotel) {
            $hotelNom = $hotel->nom_hotel;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; }
        .invoice-wrapper { max-width: 800px; margin: 30px auto; background: white; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; }
        .invoice-header { background: #ff9800; color: black; padding: 20px; text-align: center; }
        .invoice-body { padding: 30px; }
        .btn-print { background: #ff9800; color: black; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; }
        .btn-print:hover { background: #e68900; }
        @media print { .no-print { display: none; } body { background: white; } .invoice-wrapper { box-shadow: none; margin: 0; } }
    </style>
</head>
<body>
    <div class="invoice-wrapper">
        <div class="invoice-header">
            <h2 class="mb-0">HôtelCam</h2>
            <small>Facture de réservation</small>
        </div>
        <div class="invoice-body">
            <div class="text-center mb-4">
                <h4>REÇU DE PAIEMENT</h4>
                <p>Réservation N° #<?php echo str_pad($id_reservation, 6, '0', STR_PAD_LEFT); ?></p>
            </div>
            
            <div class="row mb-4">
                <div class="col-6">
                    <strong>Client :</strong><br>
                    <?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?><br>
                    <?php echo htmlspecialchars($user['email']); ?><br>
                    <?php echo htmlspecialchars($user['telephone']); ?>
                </div>
                <div class="col-6 text-end">
                    <strong>Hôtel :</strong><br>
                    <?php echo htmlspecialchars($hotelNom); ?><br>
                    Date: <?php echo date('d/m/Y H:i'); ?>
                </div>
            </div>
            
            <div class="alert alert-info">
                <strong>Séjour :</strong> Du <?php echo date('d/m/Y', strtotime($reservation->date_arrive)); ?> au <?php echo date('d/m/Y', strtotime($reservation->date_depart)); ?>
            </div>
            
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr><th>Espace</th><th>Quantité</th><th>Prix unitaire</th><th>Total</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($lignes as $ligne): 
                        $nom = "";
                        $prix = 0;
                        if ($ligne->chambre_numero) {
                            $nom = "Chambre n°" . $ligne->chambre_numero . " (" . $ligne->type_chambre . ")";
                            $prix = $ligne->chambre_prix;
                        } elseif ($ligne->salle_numero) {
                            $nom = "Salle n°" . $ligne->salle_numero . " (" . $ligne->type_salle . ")";
                            $prix = $ligne->salle_prix;
                        } elseif ($ligne->numero_table) {
                            $nom = "Table n°" . $ligne->numero_table;
                            $prix = 5000;
                        }
                    ?>
                    <tr>
                        <td><?php echo $nom; ?></td>
                        <td><?php echo $ligne->nombre_espace ?? 1; ?></td>
                        <td><?php echo number_format($prix, 0, ',', ' '); ?> FCFA<\/td>
                        <td class="text-warning fw-bold"><?php echo number_format($ligne->prix_total, 0, ',', ' '); ?> FCFA<\/td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr><td colspan="3" class="text-end fw-bold">TOTAL<\/td><td class="text-warning fw-bold"><?php echo number_format($total, 0, ',', ' '); ?> FCFA<\/td></tr>
                </tfoot>
            </table>
            
            <div class="alert alert-success mt-3">
                <strong>✓ Paiement confirmé</strong><br>
                Mode de paiement: <?php echo isset($_GET['mode']) ? htmlspecialchars($_GET['mode']) : 'Espèces'; ?><br>
                Date du paiement: <?php echo date('d/m/Y H:i'); ?>
            </div>
            
            <div class="text-center mt-4 no-print">
                <button class="btn-print" onclick="window.print()"><i class="bi bi-printer"></i> Imprimer / Télécharger PDF</button>
                <a href="mes-reservation.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
            </div>
        </div>
    </div>
</body>
</html>