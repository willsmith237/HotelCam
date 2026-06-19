<?php
// views/employe/reservations.php
require_once '../../config/check_session.php';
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        .badge-acceptee { background: #10b981; }
        .badge-attente { background: #f59e0b; }
        .badge-refusee { background: #ef4444; }
        .modal-custom { background: #1a1a1a; color: white; }
    </style>
</head>
<body>
    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white">
                <i class="bi bi-calendar-check text-warning"></i> 
                Gestion des réservations - <?php echo htmlspecialchars($user['nom_hotel']); ?>
            </h2>
            <a href="dashboard.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo htmlspecialchars($_GET['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo htmlspecialchars($_GET['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="card bg-dark text-white">
            <div class="card-body">
                <table id="tableReservations" class="table table-bordered table-custom">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Espaces réservés</th>
                            <th>Dates</th>
                            <th>Total (FCFA)</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($reservations && count($reservations) > 0): ?>
                            <?php foreach ($reservations as $reservation): 
                                // Récupérer les détails des espaces
                                $ligneModel = new LigneReservationModels();
                                $lignes = $ligneModel->findByReservation($reservation->id_reservation);
                                
                                $espaces_liste = [];
                                $total = 0;
                                foreach ($lignes as $ligne) {
                                    if ($ligne->chambre_numero) {
                                        $espaces_liste[] = 'Chambre n°' . $ligne->chambre_numero;
                                    } elseif ($ligne->salle_numero) {
                                        $espaces_liste[] = 'Salle n°' . $ligne->salle_numero;
                                    } elseif ($ligne->numero_table) {
                                        $espaces_liste[] = 'Table n°' . $ligne->numero_table;
                                    }
                                    $total += $ligne->prix_total;
                                }
                            ?>
                            <tr>
                                <td><?php echo $reservation->id_reservation; ?></td>
                                <td><?php echo htmlspecialchars($reservation->client_prenom . ' ' . $reservation->client_nom); ?></td>
                                <td><?php echo htmlspecialchars($reservation->client_email); ?></td>
                                <td><?php echo htmlspecialchars($reservation->client_telephone); ?></td>
                                <td>
                                    <?php echo implode('<br>', $espaces_liste); ?>
                                 </td>
                                <td>
                                    Du <?php echo date('d/m/Y', strtotime($reservation->date_arrive)); ?><br>
                                    Au <?php echo date('d/m/Y', strtotime($reservation->date_depart)); ?>
                                 </td>
                                <td> class="text-warning fw-bold"><?php echo number_format($total, 0, ',', ' '); ?></td>
                                <td>
                                    <?php if ($reservation->statut == 'acceptee'): ?>
                                        <span class="badge badge-acceptee">Acceptée</span>
                                    <?php elseif ($reservation->statut == 'en_attente'): ?>
                                        <span class="badge badge-attente">En attente</span>
                                    <?php elseif ($reservation->statut == 'refusee'): ?>
                                        <span class="badge badge-refusee">Refusée</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary"><?php echo $reservation->statut; ?></span>
                                    <?php endif; ?>
                                 </td>
                                <td>
                                    <?php if ($reservation->statut == 'en_attente'): ?>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-sm btn-success" onclick="accepterReservation(<?php echo $reservation->id_reservation; ?>)">
                                                <i class="bi bi-check-lg"></i> Accepter
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="ouvrirModalRefus(<?php echo $reservation->id_reservation; ?>, '<?php echo htmlspecialchars($reservation->client_prenom . ' ' . $reservation->client_nom); ?>')">
                                                <i class="bi bi-x-lg"></i> Refuser
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-secondary">Déjà traitée</span>
                                    <?php endif; ?>
                                 </td>
                             </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                             <tr>
                                 <td colspan="9" class="text-center">Aucune réservation trouvée</td>
                             </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Modal pour refus avec message -->
    <div class="modal fade" id="modalRefus" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title"><i class="bi bi-x-circle text-danger"></i> Refuser la réservation</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formRefus" method="POST">
                    <div class="modal-body">
                        <p>Client: <strong id="clientNom"></strong></p>
                        <label class="form-label">Raison du refus <span class="text-danger">*</span></label>
                        <textarea name="message_refus" class="form-control bg-dark text-white border-secondary" rows="4" required placeholder="Expliquez la raison du refus..."></textarea>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Confirmer le refus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#tableReservations").DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json"
                },
                order: [[0, 'desc']]
            });
        });
        
        function accepterReservation(id) {
            if (confirm('Confirmez-vous l\'acceptation de cette réservation ?')) {
                window.location.href = '../../controlleurs/reservation/GestionReservationControllers.php?action=accepter&id=' + id;
            }
        }
        
        function ouvrirModalRefus(id, nom) {
            document.getElementById('clientNom').innerText = nom;
            document.getElementById('formRefus').action = '../../controlleurs/reservation/GestionReservationControllers.php?action=refuser&id=' + id;
            new bootstrap.Modal(document.getElementById('modalRefus')).show();
        }
    </script>
</body>
</html>