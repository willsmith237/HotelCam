<?php
// views/employe/reservations-employe.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';

requireUserType('admin');
//requireUserType('employe');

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
        body { background: #0d0d0d; }
        .table-custom { background: #1a1a1a; color: white; }
        .table-custom th { background: #2d2d2d; }
        .badge-attente { background: #f59e0b; }
        .badge-acceptee { background: #10b981; }
        .badge-refusee { background: #ef4444; }
    </style>
</head>
<body>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-white"><i class="bi bi-calendar-check text-warning"></i> Toutes les réservations</h2>
        <a href="dashboard-employe.php" class="btn btn-outline-secondary">Retour</a>
    </div>
    
    <div class="card bg-dark text-white">
        <div class="card-body p-0">
            <table id="tableReservations" class="table table-bordered table-custom mb-0">
                <thead>
                    <tr><th>ID</th><th>Client</th><th>Contact</th><th>Espaces réservés</th><th>Dates</th><th>Total</th><th>Statut</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $resa):
                        $ligneModel = new LigneReservationModels();
                        $lignes = $ligneModel->findByReservation($resa->id_reservation);
                        $espaces = []; $total = 0;
                        foreach ($lignes as $l) {
                            if ($l->chambre_numero) $espaces[] = "Chambre {$l->chambre_numero}";
                            elseif ($l->salle_numero) $espaces[] = "Salle {$l->salle_numero}";
                            elseif ($l->numero_table) $espaces[] = "Table {$l->numero_table}";
                            $total += $l->prix_total;
                        }
                    ?>
                    <tr>
                        <td><?php echo $resa->id_reservation; ?></td>
                        <td><?php echo htmlspecialchars($resa->client_prenom . ' ' . $resa->client_nom); ?></td>
                        <td><?php echo $resa->client_email; ?><br><small><?php echo $resa->client_telephone; ?></small></td>
                        <td><?php echo implode('<br>', $espaces); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($resa->date_arrive)); ?> → <?php echo date('d/m/Y', strtotime($resa->date_depart)); ?></td>
                        <td class="text-warning"><?php echo number_format($total, 0, ',', ' '); ?> FCFA</td>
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
                                <button class="btn btn-sm btn-success me-1" onclick="accepter(<?php echo $resa->id_reservation; ?>)"><i class="bi bi-check-lg"></i></button>
                                <button class="btn btn-sm btn-danger" onclick="ouvrirRefus(<?php echo $resa->id_reservation; ?>, '<?php echo addslashes($resa->client_prenom . ' ' . $resa->client_nom); ?>')"><i class="bi bi-x-lg"></i></button>
                            <?php else: ?>
                                <span class="text-secondary">Traité</span>
                            <?php endif; ?>
                         </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRefus" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content bg-dark text-white"><div class="modal-header border-secondary"><h5 class="modal-title"><i class="bi bi-x-circle text-danger"></i> Refuser la réservation</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
<form id="formRefus" method="POST"><div class="modal-body"><p>Client: <strong id="clientNom"></strong></p><textarea name="message_refus" class="form-control bg-dark text-white border-secondary" rows="4" required placeholder="Raison du refus..."></textarea></div><div class="modal-footer border-secondary"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button><button type="submit" class="btn btn-danger">Confirmer le refus</button></div></form></div></div></div>

<script>
$(document).ready(function() { $('#tableReservations').DataTable({ language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json" }, order: [[0, 'desc']] }); });
function accepter(id) { if(confirm('Accepter cette réservation ?')) window.location.href = '../../controlleurs/reservation/GestionReservationControllers.php?action=accepter&id='+id; }
function ouvrirRefus(id, nom) { document.getElementById('clientNom').innerText = nom; document.getElementById('formRefus').action = '../../controlleurs/reservation/GestionReservationControllers.php?action=refuser&id='+id; new bootstrap.Modal(document.getElementById('modalRefus')).show(); }
</script>
<script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
</body>
</html>