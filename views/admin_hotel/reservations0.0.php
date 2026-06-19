<?php
// views/admin_hotel/reservations.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';

requireUserType('admin');

$user = getCurrentUser();
$id_hotel = $user['id_hotel'];

$reservationModel = new ReservationModels();
$reservations = $reservationModel->findReservationsByHotel($id_hotel);

// Récupérer les validations stockées en session
$validations = isset($_SESSION['reservations_validees']) ? $_SESSION['reservations_validees'] : [];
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
</head>
<body class="bg-dark">
    <div class="container-fluid p-4">
        <h2 class="text-warning mb-4">Gestion des réservations</h2>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>
        
        <div class="card bg-dark text-white">
            <div class="card-body">
                <table id="tableReservations" class="table table-bordered text-white">
                    <thead class="bg-secondary">
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Contact</th>
                            <th>Espace</th>
                            <th>Dates</th>
                            <th>Montant</th>
                            <th>Validée par</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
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
                            
                            // Récupérer le nom de l'employé qui a validé depuis la session
                            $employerNom = isset($validations[$resa->id_reservation]) ? $validations[$resa->id_reservation]['employer_nom'] : null;
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($resa->client_prenom . ' ' . $resa->client_nom); ?></td>
                            <td><?php echo $resa->client_email; ?><br><small><?php echo $resa->client_telephone; ?></small></td>
                            <td><?php echo implode('<br>', $espaces); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($resa->date_arrive)); ?> → <?php echo date('d/m/Y', strtotime($resa->date_depart)); ?></td>
                            <td class="text-warning"><?php echo number_format($total, 0, ',', ' '); ?> FCFA</td>
                            <td>
                                <?php if ($resa->statut == 'acceptee' && $employerNom): ?>
                                    <span class="text-info"><?php echo htmlspecialchars($employerNom); ?></span>
                                <?php elseif ($resa->statut == 'acceptee'): ?>
                                    <span class="text-info">Validée</span>
                                <?php else: ?>
                                    <span class="text-secondary">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($resa->statut == 'en_attente'): ?>
                                    <span class="badge bg-warning text-dark">En attente</span>
                                <?php elseif ($resa->statut == 'acceptee'): ?>
                                    <span class="badge bg-success">Acceptée</span>
                                <?php elseif ($resa->statut == 'refusee'): ?>
                                    <span class="badge bg-danger">Refusée</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($resa->statut == 'en_attente'): ?>
                                    <div class="d-flex gap-2">
                                        <a href="../../controlleurs/reservationcontrollers/11111111111.php?action=accepter&id=<?php echo $resa->id_reservation; ?>" 
                                           class="btn btn-sm btn-success" onclick="return confirm('Accepter cette réservation ?')">
                                            <i class="bi bi-check-lg"></i> Accepter
                                        </a>
                                        <button class="btn btn-sm btn-danger" onclick="ouvrirModalRefus(<?php echo $resa->id_reservation; ?>)">
                                            <i class="bi bi-x-lg"></i> Refuser
                                        </button>
                                    </div>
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
    
    <!-- Modal pour le refus -->
    <div class="modal fade" id="modalRefus" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-white">
                <div class="modal-header">
                    <h5 class="modal-title">Refuser la réservation</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formRefus" method="POST">
                    <div class="modal-body">
                        <label class="form-label">Motif du refus</label>
                        <textarea name="motif" class="form-control bg-dark text-white" rows="4" required placeholder="Veuillez expliquer la raison du refus..."></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Confirmer le refus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        $(document).ready(function() {
            $('#tableReservations').DataTable({ 
                language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json" },
                order: [[0, 'desc']]
            });
        });
        
        function ouvrirModalRefus(id) {
            document.getElementById('formRefus').action = '../../controlleurs/reservationcontrollers/11111111111.php?action=refuser&id=' + id;
            new bootstrap.Modal(document.getElementById('modalRefus')).show();
        }
    </script>
    <script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
</body>
</html>