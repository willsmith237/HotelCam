<?php
// controlleurs/client/ClientsHotelControllers.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../controlleurs/package.php';

// Vérifier que l'utilisateur est admin ou employé
if (!isset($_SESSION['user']) || ($_SESSION['user']['type'] !== 'admin' && $_SESSION['user']['type'] !== 'employe')) {
    header('Location: ../inscription/connexion.php?error=1&msg=Accès non autorisé');
    exit;
}

$id_hotel = $_SESSION['user']['id_hotel'];
$reservationModel = new ReservationModels();
$clients = $reservationModel->getClientsByHotel($id_hotel);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients de l'hôtel - HotelCam</title>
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
            background: #ffffff;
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
            text-decoration: none;
        }
        .btn-back:hover {
            background: #5a6268;
            color: white;
        }

        #tableClients {
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            background: #ffffff;
        }

        #tableClients thead {
            background: #212529;
            color: white;
        }

        #tableClients thead th {
            padding: 15px;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
        }

        #tableClients tbody td {
            padding: 12px;
            text-align: center;
            vertical-align: middle;
            background: #ffffff;
        }

        #tableClients tbody tr:nth-child(even) td {
            background-color: #f8f9fa;
        }

        #tableClients tbody tr:hover td {
            background-color: #fff3cd;
            transition: 0.3s;
        }

        .badge-count {
            background: #ff9800;
            color: black;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .total-montant {
            font-weight: 700;
            color: #ff9800;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">
            <i class="bi bi-people-fill text-warning me-2"></i>
            Clients ayant réservé
        </h2>
    </div>

    <table id="tableClients" class="table table-bordered shadow-sm w-100">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom complet</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Nombre de réservations</th>
                <th>Montant total (FCFA)</th>
                <th>Dernière réservation</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($clients && count($clients) > 0): ?>
                <?php $i = 1; foreach ($clients as $client): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><strong><?php echo htmlspecialchars($client->prenom . ' ' . $client->nom); ?></strong></td>
                        <td><?php echo htmlspecialchars($client->email); ?></td>
                        <td><?php echo htmlspecialchars($client->telephone); ?></td>
                        <td><span class="badge-count"><?php echo $client->nombre_reservations; ?> réservation(s)</span></td>
                        <td class="total-montant"><?php echo number_format($client->montant_total, 0, ',', ' '); ?> FCFA</td>
                        <td><?php echo date('d/m/Y', strtotime($client->derniere_reservation)); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="bi bi-people-fill fs-1 text-secondary"></i>
                        <p class="mt-2">Aucun client n'a encore effectué de réservation dans cet hôtel.</p>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    $(document).ready(function() {
        $("#tableClients").DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json"
            },
            order: [[0, 'asc']],
            pageLength: 10
        });
    });
</script>

</body>
</html>