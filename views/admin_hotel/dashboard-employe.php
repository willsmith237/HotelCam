<?php
// views/employe/dashboard-employe.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';

requireUserType('admin');
//requireUserType('employe');

$user = getCurrentUser();
$id_hotel = $user['id_hotel'];

$reservationModel = new ReservationModels();
$reservations = $reservationModel->findReservationsByHotel($id_hotel);
$reservationsAttente = $reservationModel->findReservationsEnAttenteByHotel($id_hotel);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Employé - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <link rel="stylesheet" href="../../tools/datatables/datatables.min.css">
    <script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>
    <script src="../../tools/datatables/datatables.min.js"></script>
    <style>
        body { background: #0d0d0d; }
        .sidebar { background: #1a1a1a; min-height: 100vh; border-right: 1px solid #2d2d2d; }
        .sidebar .nav-link { color: #aaa; padding: 12px 20px; border-radius: 10px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,152,0,0.15); color: #ff9800; }
        .stat-card { background: #1a1a1a; border-radius: 16px; padding: 20px; border: 1px solid #2d2d2d; }
        .table-custom { background: #1a1a1a; color: white; }
        .table-custom th { background: #2d2d2d; }
        .badge-attente { background: #f59e0b; }
        .badge-acceptee { background: #10b981; }
        .btn-accepter { background: #10b981; color: white; border: none; padding: 5px 12px; border-radius: 6px; }
        .btn-refuser { background: #ef4444; color: white; border: none; padding: 5px 12px; border-radius: 6px; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 px-0 sidebar">
            <div class="text-center py-4 border-bottom border-secondary">
                <div class="bg-warning text-dark fw-bold rounded-circle d-flex justify-content-center align-items-center mx-auto mb-3" style="width: 55px; height: 55px;">HC</div>
                <h5 class="mb-0 text-white">Hôtel<span class="text-warning">Cam</span></h5>
                <small class="text-secondary"><?php echo htmlspecialchars($user['nom_hotel']); ?></small>
                <small class="d-block text-secondary"><?php echo ucfirst($user['fonction']); ?></small>
            </div>
            <nav class="nav flex-column px-3 mt-4">
                <a href="dashboard-employe.php" class="nav-link active mb-2"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="reservations-employe.php" class="nav-link mb-2"><i class="bi bi-calendar-check me-2"></i> Réservations <span class="badge bg-warning text-dark ms-2"><?php echo count($reservationsAttente); ?></span></a>
                <a href="espaces-employe.php" class="nav-link mb-2"><i class="bi bi-door-open me-2"></i> Gestion des espaces</a>
                <a href="clients-employe.php" class="nav-link mb-2"><i class="bi bi-people me-2"></i> Clients</a>
                <a href="paiements-employe.php" class="nav-link mb-2"><i class="bi bi-credit-card me-2"></i> Paiements</a>
                <hr class="bg-secondary my-3">
                <a href="../../controlleurs/connexioncontrollers/LoginController.php?action=logout" class="nav-link text-danger"><i class="bi bi-box-arrow-right me-2"></i> Déconnexion</a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">
            <h2 class="text-white mb-4">👋 Bonjour <?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></h2>
            
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3"><div class="stat-card text-center"><h3 class="text-warning"><?php echo count($reservationsAttente); ?></h3><p class="text-secondary">Réservations en attente</p></div></div>
                <div class="col-md-3"><div class="stat-card text-center"><h3 class="text-warning"><?php echo count($reservations); ?></h3><p class="text-secondary">Total réservations</p></div></div>
            </div>
            
            <!-- Dernières réservations -->
            <div class="card bg-dark text-white">
                <div class="card-header bg-warning text-dark"><h5 class="mb-0"><i class="bi bi-clock-history"></i> Dernières réservations à traiter</h5></div>
                <div class="card-body p-0">
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Client</th><th>Contact</th><th>Espaces</th><th>Dates</th><th>Total</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php $limit = 0; foreach ($reservationsAttente as $resa): if($limit++ >= 5) break;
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
                                <td><?php echo htmlspecialchars($resa->client_prenom . ' ' . $resa->client_nom); ?></td>
                                <td><?php echo $resa->client_email; ?><br><small><?php echo $resa->client_telephone; ?></small></td>
                                <td><?php echo implode('<br>', $espaces); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($resa->date_arrive)); ?> - <?php echo date('d/m/Y', strtotime($resa->date_depart)); ?></td>
                                <td class="text-warning"><?php echo number_format($total, 0, ',', ' '); ?> FCFA</td>
                                <td>
                                    <button class="btn-accepter me-1" onclick="accepter(<?php echo $resa->id_reservation; ?>)"><i class="bi bi-check-lg"></i></button>
                                    <button class="btn-refuser" onclick="ouvrirRefus(<?php echo $resa->id_reservation; ?>, '<?php echo addslashes($resa->client_prenom . ' ' . $resa->client_nom); ?>')"><i class="bi bi-x-lg"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(count($reservationsAttente) == 0): ?><tr><td colspan="6" class="text-center">Aucune réservation en attente</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Refus -->
<div class="modal fade" id="modalRefus" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content bg-dark text-white"><div class="modal-header border-secondary"><h5 class="modal-title"><i class="bi bi-x-circle text-danger"></i> Refuser la réservation</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
<form id="formRefus" method="POST"><div class="modal-body"><p>Client: <strong id="clientNom"></strong></p><textarea name="message_refus" class="form-control bg-dark text-white border-secondary" rows="4" required placeholder="Raison du refus..."></textarea></div><div class="modal-footer border-secondary"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button><button type="submit" class="btn btn-danger">Confirmer le refus</button></div></form></div></div></div>

<script>
function accepter(id) { if(confirm('Accepter cette réservation ?')) window.location.href = '../../controlleurs/reservation/GestionReservationControllers.php?action=accepter&id='+id; }
function ouvrirRefus(id, nom) { document.getElementById('clientNom').innerText = nom; document.getElementById('formRefus').action = '../../controlleurs/reservation/GestionReservationControllers.php?action=refuser&id='+id; new bootstrap.Modal(document.getElementById('modalRefus')).show(); }
</script>
<script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
</body>
</html>