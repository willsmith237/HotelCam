<?php
// views/employe/reservations.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';

requireUserType('employe');

$user = getCurrentUser();
$id_hotel = $user['id_hotel'];

$reservationModel = new ReservationModels();
$reservations = $reservationModel->findReservationsByHotel($id_hotel);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des réservations - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <link rel="stylesheet" href="../../tools/datatables/datatables.min.css">
    <script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>
    <script src="../../tools/datatables/datatables.min.js"></script>
    <style>
        body {
            background-color: #f4f6f9;
        }

        /* Conteneur */
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }

        /* Titre */
        .page-title {
            color: #212529;
            font-weight: 600;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
            padding-left: 15px;
        }

        /* Tableau */
        #tableReservations {
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        /* Entête */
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

        /* Corps */
        #tableReservations tbody td {
            padding: 12px;
            text-align: center;
            vertical-align: middle;
        }

        /* Alternance des lignes */
        #tableReservations tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        /* Survol */
        #tableReservations tbody tr:hover {
            background-color: #fff3cd;
            transition: 0.3s;
        }

        /* Badges */
        .badge {
            padding: 8px 12px;
            font-size: 12px;
            border-radius: 20px;
        }
        .badge-attente {
            background: #f59e0b;
            color: white;
        }
        .badge-acceptee {
            background: #10b981;
            color: white;
        }
        .badge-refusee {
            background: #ef4444;
            color: white;
        }

        /* Actions */
        .btn-accepter {
            background: #10b981;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            transition: 0.3s;
        }
        .btn-accepter:hover {
            background: #059669;
            transform: scale(1.05);
        }
        .btn-refuser {
            background: #ef4444;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            transition: 0.3s;
        }
        .btn-refuser:hover {
            background: #dc2626;
            transform: scale(1.05);
        }

        /* DataTable */
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 5px 10px;
        }
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 5px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 5px !important;
            margin: 2px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #ffc107 !important;
            border: none !important;
            color: #000 !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #tableReservations {
                font-size: 13px;
            }
            .btn-accepter, .btn-refuser {
                font-size: 10px;
                padding: 3px 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container p-2 mt-3">
        <h2 class="page-title">
            <i class="bi bi-calendar-check-fill text-warning me-2"></i>
            Gestion des réservations
        </h2>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?php echo htmlspecialchars($_GET['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?php echo htmlspecialchars($_GET['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <table id="tableReservations" class="table table-striped table-hover table-bordered shadow-sm mt-3 w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Contact</th>
                    <th>Espace</th>
                    <th>Dates</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($reservations && count($reservations) > 0): ?>
                    <?php $i = 1; foreach ($reservations as $resa): 
                        $ligneModel = new LigneReservationModels();
                        $lignes = $ligneModel->findByReservation($resa->id_reservation);
                        $espaces = [];
                        $total = 0;
                        foreach ($lignes as $l) {
                            if ($l->chambre_numero) $espaces[] = "Chambre n°{$l->chambre_numero}";
                            elseif ($l->salle_numero) $espaces[] = "Salle n°{$l->salle_numero}";
                            elseif ($l->numero_table) $espaces[] = "Table n°{$l->numero_table}";
                            $total += $l->prix_total;
                        }
                    ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($resa->client_prenom . ' ' . $resa->client_nom); ?></td>
                            <td><?php echo $resa->client_email; ?><br><small class="text-muted"><?php echo $resa->client_telephone; ?></small></td>
                            <td><?php echo implode('<br>', $espaces); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($resa->date_arrive)); ?> → <?php echo date('d/m/Y', strtotime($resa->date_depart)); ?></td>
                            <td class="text-warning fw-bold"><?php echo number_format($total, 0, ',', ' '); ?> FCFA</td>
                            <td>
                                <?php if ($resa->statut == 'en_attente'): ?>
                                    <span class="badge badge-attente">En attente</span>
                                <?php elseif ($resa->statut == 'acceptee'): ?>
                                    <span class="badge badge-acceptee">Acceptée</span>
                                <?php elseif ($resa->statut == 'refusee'): ?>
                                    <span class="badge badge-refusee">Refusée</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?php echo $resa->statut; ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($resa->statut == 'en_attente'): ?>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="../../controlleurs/reservationcontrollers/ReservationControllers.php?action=accepter&id=<?php echo $resa->id_reservation; ?>" 
                                           class="btn-accepter" onclick="return confirm('Accepter cette réservation ?')">
                                            <i class="bi bi-check-lg"></i> Accepter
                                        </a>
                                        <button class="btn-refuser" onclick="ouvrirModalRefus(<?php echo $resa->id_reservation; ?>)">
                                            <i class="bi bi-x-lg"></i> Refuser
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <span class="text-secondary">Traité</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="bi bi-inbox fs-1 text-secondary"></i>
                            <p class="mt-2">Aucune réservation trouvée</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Modal pour le refus -->
    <div class="modal fade" id="modalRefus" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title text-dark">
                        <i class="bi bi-x-circle-fill me-2"></i>
                        Refuser la réservation
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formRefus" method="POST">
                    <div class="modal-body">
                        <label class="form-label fw-bold">Motif du refus</label>
                        <textarea name="motif" class="form-control" rows="4" required placeholder="Veuillez expliquer la raison du refus..."></textarea>
                        <small class="text-muted mt-2 d-block">Ce message sera envoyé au client.</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-check-lg"></i> Confirmer le refus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        $(document).ready(function() {
            $('#tableReservations').DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json"
                },
                order: [[0, 'desc']]
            });
        });
        
        function ouvrirModalRefus(id) {
            document.getElementById('formRefus').action = '../../controlleurs/reservationcontrollers/ReservationControllers.php?action=refuser&id=' + id;
            new bootstrap.Modal(document.getElementById('modalRefus')).show();
        }
    </script>
    <script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
</body>
</html>