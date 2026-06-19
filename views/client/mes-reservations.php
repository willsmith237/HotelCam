<?php
// views/client/mes-reservations.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';
requireUserType('client');

$user = getCurrentUser();
$id_client = $user['id'];

// Récupérer les réservations du client connecté uniquement
$reservationModel = new ReservationModels();
$reservations = $reservationModel->findByClient($id_client);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes réservations - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <link rel="stylesheet" href="../../tools/datatables/datatables.min.css">
    <script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>
    <script src="../../tools/datatables/datatables.min.js"></script>
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            margin-top: 30px;
        }

        .page-title {
            color: #ff9800;
            font-weight: 600;
            margin-bottom: 20px;
            border-left: 4px solid #ff9800;
            padding-left: 15px;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            border-radius: 8px;
            padding: 8px 20px;
            transition: 0.3s;
        }
        .btn-back:hover {
            background: #5a6268;
            color: white;
        }

        #tableReservations {
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        #tableReservations thead {
            background: #212529;
            color: white;
        }

        #tableReservations thead th {
            padding: 15px;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
        }

        #tableReservations tbody td {
            padding: 12px;
            text-align: center;
            vertical-align: middle;
        }

        #tableReservations tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        #tableReservations tbody tr:hover {
            background-color: #fff3cd;
            transition: 0.3s;
        }

        .badge {
            padding: 8px 12px;
            font-size: 12px;
            border-radius: 20px;
        }
        .badge-attente { background: #f59e0b; color: white; }
        .badge-acceptee { background: #10b981; color: white; }
        .badge-refusee { background: #ef4444; color: white; }
        .badge-annulee { background: #6b7280; color: white; }

        .btn-facture {
            background: #ff9800;
            color: black;
            border: none;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            transition: 0.3s;
        }
        .btn-facture:hover {
            background: #e68900;
            transform: scale(1.05);
        }

        .total-price {
            font-weight: 700;
            color: #ff9800;
        }

        @media (max-width: 768px) {
            #tableReservations { font-size: 13px; }
            .btn-facture { font-size: 10px; padding: 3px 8px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">
            <i class="bi bi-calendar-check-fill text-warning me-2"></i>
            Mes réservations
        </h2>
        <a href="client.php" class="btn-back">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php echo htmlspecialchars($_GET['msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php echo htmlspecialchars($_GET['msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <table id="tableReservations" class="table table-striped table-hover table-bordered shadow-sm w-100">
        <thead>
            <tr>
                <th>#</th>
                <th>Date réservation</th>
                <th>Dates séjour</th>
                <th>Espace réservé</th>
                <th>Hôtel</th>
                <th>Total (FCFA)</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($reservations && count($reservations) > 0): ?>
                <?php $i = 1; foreach ($reservations as $resa): 
                    // Récupérer les lignes de réservation
                    $ligneModel = new LigneReservationModels();
                    $lignes = $ligneModel->findByReservation($resa->id_reservation);
                    
                    $espaces = [];
                    $total = 0;
                    $hotelNom = '';
                    
                    foreach ($lignes as $ligne) {
                        // Récupérer le nom de l'espace
                        if (!empty($ligne->chambre_numero)) {
                            $espaces[] = "Chambre n°" . $ligne->chambre_numero . " (" . ($ligne->type_chambre ?? 'standard') . ")";
                        } elseif (!empty($ligne->salle_numero)) {
                            $espaces[] = "Salle n°" . $ligne->salle_numero . " (" . ($ligne->type_salle ?? 'standard') . ")";
                        } elseif (!empty($ligne->numero_table)) {
                            $espaces[] = "Table n°" . $ligne->numero_table;
                        }
                        
                        // Total
                        $total += $ligne->prix_total;
                        
                        // Récupérer le nom de l'hôtel depuis $ligne (qui contient maintenant nom_hotel)
                        if (empty($hotelNom) && !empty($ligne->nom_hotel)) {
                            $hotelNom = $ligne->nom_hotel;
                        }
                    }
                ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($resa->date_reservation)); ?></td>
                    <td>
                        <strong>Arrivée:</strong> <?php echo date('d/m/Y', strtotime($resa->date_arrive)); ?><br>
                        <strong>Départ:</strong> <?php echo date('d/m/Y', strtotime($resa->date_depart)); ?>
                    </td>
                    <td>
                        <?php echo implode('<br>', $espaces); ?>
                        <?php if (count($lignes) > 1): ?>
                            <small class="text-muted"> (<?php echo count($lignes); ?> espaces)</small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="fw-bold"><?php echo htmlspecialchars($hotelNom ?: 'Non défini'); ?></span>
                    </td>
                    <td class="total-price"><?php echo number_format($total, 0, ',', ' '); ?></td>
                    <td>
                        <?php if ($resa->statut == 'en_attente'): ?>
                            <span class="badge badge-attente">En attente</span>
                        <?php elseif ($resa->statut == 'acceptee'): ?>
                            <span class="badge badge-acceptee">Acceptée</span>
                        <?php elseif ($resa->statut == 'refusee'): ?>
                            <span class="badge badge-refusee">Refusée</span>
                        <?php elseif ($resa->statut == 'annulee'): ?>
                            <span class="badge badge-annulee">Annulée</span>
                        <?php else: ?>
                            <span class="badge bg-secondary"><?php echo $resa->statut; ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="facture.php?id=<?php echo $resa->id_reservation; ?>" 
                           class="btn-facture" 
                           title="Voir la facture">
                            <i class="bi bi-receipt"></i> Facture
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <i class="bi bi-inbox fs-1 text-secondary"></i>
                        <p class="mt-2 text-secondary">Vous n'avez aucune réservation pour le moment.</p>
                        <a href="accueil-client.php" class="btn btn-warning btn-sm mt-2">
                            <i class="bi bi-search"></i> Découvrir nos espaces
                        </a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    $(document).ready(function() {
        $("#tableReservations").DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json"
            },
            order: [[0, 'desc']],
            pageLength: 10
        });
    });
</script>

</body>
</html>