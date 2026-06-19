<?php
// views/client/mes-paiements.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';
requireUserType('client');

$user = getCurrentUser();
$id_client = $user['id'];

$paiementModel = new PaiementModels();
$paiements = $paiementModel->findPaiementsByClient($id_client);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes paiements - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <link rel="stylesheet" href="../../tools/datatables/datatables.min.css">
    <script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>
    <script src="../../tools/datatables/datatables.min.js"></script>
    <style>
        body { background-color: #f4f6f9; font-family: 'Poppins', sans-serif; }
        .container { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); margin-top: 30px; }
        .page-title { color: #ff9800; font-weight: 600; margin-bottom: 20px; border-left: 4px solid #ff9800; padding-left: 15px; }
        .btn-back { background: #6c757d; color: white; border-radius: 8px; padding: 8px 20px; transition: 0.3s; text-decoration: none; }
        .btn-back:hover { background: #5a6268; color: white; }
        #tablePaiements { border-collapse: collapse; border-radius: 10px; overflow: hidden; background: #fff; width: 100%; }
        #tablePaiements thead { background: #212529; color: white; }
        #tablePaiements thead th { padding: 15px; text-align: center; font-size: 14px; font-weight: 600; }
        #tablePaiements tbody td { padding: 12px; text-align: center; vertical-align: middle; }
        #tablePaiements tbody tr:nth-child(even) { background-color: #f8f9fa; }
        #tablePaiements tbody tr:hover { background-color: #fff3cd; transition: 0.3s; }
        .badge-paye { background: #10b981; color: white; padding: 8px 12px; border-radius: 20px; font-size: 12px; }
        .total-price { font-weight: 700; color: #ff9800; }
        .btn-facture { background: #ff9800; color: black; border: none; padding: 5px 12px; border-radius: 6px; font-size: 12px; transition: 0.3s; text-decoration: none; display: inline-block; }
        .btn-facture:hover { background: #e68900; transform: scale(1.05); }
        @media (max-width: 768px) { #tablePaiements { font-size: 13px; } .btn-facture { font-size: 10px; padding: 4px 8px; } }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">
            <i class="bi bi-credit-card-fill text-warning me-2"></i> 
            Mes paiements
        </h2>
        <a href="client.php" class="btn-back">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <table id="tablePaiements" class="table table-striped table-hover table-bordered shadow-sm w-100">
        <thead>
            <tr>
                <th>#</th>
                <th>Date paiement</th>
                <th>Hôtel</th>
                <th>Réservation N°</th>
                <th>Séjour</th>
                <th>Montant (FCFA)</th>
                <th>Mode de paiement</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($paiements && count($paiements) > 0): ?>
                <?php $i = 1; foreach ($paiements as $paiement): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($paiement->date_paiement)); ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($paiement->nom_hotel); ?></strong><br>
                            <small class="text-muted"><?php echo htmlspecialchars($paiement->ville); ?></small>
                        </td>
                        <td>#<?php echo str_pad($paiement->id_reservation, 6, '0', STR_PAD_LEFT); ?></td>
                        <td>
                            <?php echo date('d/m/Y', strtotime($paiement->date_arrive)); ?><br>
                            <small>→ <?php echo date('d/m/Y', strtotime($paiement->date_depart)); ?></small>
                        </td>
                        <td class="total-price"><?php echo number_format($paiement->montant, 0, ',', ' '); ?> FCFA</td>
                        <td>
                            <?php 
                            $mode = '';
                            switch($paiement->mode_paiement) {
                                case 'orange_money': $mode = 'Orange Money'; break;
                                case 'mobile_money': $mode = 'Mobile Money'; break;
                                case 'carte_bancaire': $mode = 'Carte bancaire'; break;
                                default: $mode = 'Espèces';
                            }
                            echo htmlspecialchars($mode);
                            ?>
                        </td>
                        <td><span class="badge-paye">Payé</span></td>
                        <td>
                            <a href="facture.php?id=<?php echo $paiement->id_reservation; ?>" class="btn-facture">
                                <i class="bi bi-receipt"></i> Reçu
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <i class="bi bi-inbox fs-1 text-secondary"></i>
                        <p class="mt-2">Vous n'avez aucun paiement effectué pour le moment.</p>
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
        $("#tablePaiements").DataTable({ 
            language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json" }, 
            order: [[0, 'desc']], 
            pageLength: 10 
        });
    });
</script>

</body>
</html>