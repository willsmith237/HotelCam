<?php
// views/client/mes-reservations.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';
requireUserType('client');

$user = getCurrentUser();
$id_client = $user['id'];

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
        body { background-color: #f4f6f9; font-family: 'Poppins', sans-serif; }
        .container { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); margin-top: 30px; }
        .page-title { color: #ff9800; font-weight: 600; margin-bottom: 20px; border-left: 4px solid #ff9800; padding-left: 15px; }
        .btn-back { background: #6c757d; color: white; border-radius: 8px; padding: 8px 20px; transition: 0.3s; text-decoration: none; }
        .btn-back:hover { background: #5a6268; color: white; }
        #tableReservations { border-collapse: collapse; border-radius: 10px; overflow: hidden; background: #fff; width: 100%; }
        #tableReservations thead { background: #212529; color: white; }
        #tableReservations thead th { padding: 15px; text-align: center; font-size: 14px; font-weight: 600; }
        #tableReservations tbody td { padding: 12px; text-align: center; vertical-align: middle; }
        #tableReservations tbody tr:nth-child(even) { background-color: #f8f9fa; }
        #tableReservations tbody tr:hover { background-color: #fff3cd; transition: 0.3s; }
        .badge { padding: 8px 12px; font-size: 12px; border-radius: 20px; }
        .badge-attente { background: #f59e0b; color: white; }
        .badge-acceptee { background: #10b981; color: white; }
        .badge-refusee { background: #ef4444; color: white; }
        .badge-annulee { background: #6b7280; color: white; }
        .badge-payee { background: #3b82f6; color: white; }
        .btn-payer { background: #10b981; color: white; border: none; padding: 8px 15px; border-radius: 6px; font-size: 12px; transition: 0.3s; cursor: pointer; }
        .btn-payer:hover { background: #059669; transform: scale(1.05); }
        .btn-facture { background: #ff9800; color: black; border: none; padding: 8px 15px; border-radius: 6px; font-size: 12px; transition: 0.3s; text-decoration: none; display: inline-block; }
        .btn-facture:hover { background: #e68900; transform: scale(1.05); }
        .total-price { font-weight: 700; color: #ff9800; }
        @media (max-width: 768px) { #tableReservations { font-size: 13px; } .btn-payer, .btn-facture { font-size: 10px; padding: 4px 8px; } }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title"><i class="bi bi-calendar-check-fill text-warning me-2"></i> Mes réservations</h2>
        <a href="client.php" class="btn-back"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>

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
            </td>
        </thead>
        <tbody>
            <?php if ($reservations && count($reservations) > 0): ?>
                <?php $i = 1; foreach ($reservations as $resa): 
                    $ligneModel = new LigneReservationModels();
                    $lignes = $ligneModel->findByReservation($resa->id_reservation);
                    $espaces = []; $total = 0; $hotelNom = '';
                    foreach ($lignes as $ligne) {
                        if (!empty($ligne->chambre_numero)) $espaces[] = "Chambre n°" . $ligne->chambre_numero;
                        elseif (!empty($ligne->salle_numero)) $espaces[] = "Salle n°" . $ligne->salle_numero;
                        elseif (!empty($ligne->numero_table)) $espaces[] = "Table n°" . $ligne->numero_table;
                        $total += $ligne->prix_total;
                        if (empty($hotelNom) && !empty($ligne->nom_hotel)) $hotelNom = $ligne->nom_hotel;
                    }
                ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($resa->date_reservation)); ?></td>
                    <td><strong>Arrivée:</strong> <?php echo date('d/m/Y', strtotime($resa->date_arrive)); ?><br><strong>Départ:</strong> <?php echo date('d/m/Y', strtotime($resa->date_depart)); ?></td>
                    <td><?php echo implode('<br>', $espaces); ?></td>
                    <td><span class="fw-bold"><?php echo htmlspecialchars($hotelNom ?: 'Non défini'); ?></span></td>
                    <td class="total-price"><?php echo number_format($total, 0, ',', ' '); ?></td>
                    <td>
                        <?php if ($resa->statut == 'en_attente'): ?>
                            <span class="badge badge-attente">En attente</span>
                        <?php elseif ($resa->statut == 'acceptee'): ?>
                            <span class="badge badge-acceptee">Acceptée - En attente de paiement</span>
                        <?php elseif ($resa->statut == 'payee'): ?>
                            <span class="badge badge-payee">Payée</span>
                        <?php elseif ($resa->statut == 'refusee'): ?>
                            <span class="badge badge-refusee">Refusée</span>
                        <?php elseif ($resa->statut == 'annulee'): ?>
                            <span class="badge badge-annulee">Annulée</span>
                        <?php else: ?>
                            <span class="badge bg-secondary"><?php echo $resa->statut; ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($resa->statut == 'acceptee'): ?>
                            <button class="btn-payer" onclick="ouvrirPaiement(<?php echo $resa->id_reservation; ?>, <?php echo $total; ?>, '<?php echo addslashes($hotelNom); ?>', '<?php echo addslashes(implode(', ', $espaces)); ?>')">
                                <i class="bi bi-credit-card"></i> Payer
                            </button>
                        <?php elseif ($resa->statut == 'payee'): ?>
                            <a href="facture.php?id=<?php echo $resa->id_reservation; ?>" class="btn-facture"><i class="bi bi-receipt"></i> Facture</a>
                        <?php elseif ($resa->statut == 'en_attente'): ?>
                            <span class="text-secondary">En attente de validation</span>
                        <?php elseif ($resa->statut == 'refusee'): ?>
                            <span class="text-danger">Réservation refusée</span>
                        <?php elseif ($resa->statut == 'annulee'): ?>
                            <span class="text-secondary">Réservation annulée</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center py-4"><i class="bi bi-inbox fs-1 text-secondary"></i><p class="mt-2">Vous n'avez aucune réservation pour le moment.</p><a href="accueil-client.php" class="btn btn-warning btn-sm mt-2">Découvrir nos espaces</a></td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal de paiement -->
<div class="modal fade" id="modalPaiement" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="bi bi-credit-card me-2"></i> Paiement de votre réservation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalPaiementBody"></div>
        </div>
    </div>
</div>

<script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>
<script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {
        $("#tableReservations").DataTable({ 
            language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json" }, 
            order: [[0, 'desc']], 
            pageLength: 10 
        });
    });
    
    var paiementModal = new bootstrap.Modal(document.getElementById('modalPaiement'));
    
    function ouvrirPaiement(idReservation, montant, hotelNom, espaceDetails) {
        // Réinitialiser le corps du modal
        $('#modalPaiementBody').html(`
            <div class="simulator-box p-3">
                <div class="alert alert-dark text-center py-2" style="background: #e9ecef; color:#000;">
                    <strong>Réservation N° #${idReservation}</strong><br>
                    <small>Hôtel: ${hotelNom}</small><br>
                    <small>Espace: ${espaceDetails.substring(0, 100)}</small>
                </div>
                <div class="alert alert-info text-center mt-3"><strong>Montant à payer : ${montant.toLocaleString()} FCFA</strong></div>
                <form id="formPaiement">
                    <input type="hidden" name="id_reservation" value="${idReservation}">
                    <input type="hidden" name="montant" value="${montant}">
                    <div class="form-group mb-3">
                        <label><i class="bi bi-university me-1"></i> Opérateur :</label>
                        <select name="operator" id="operator" class="form-control" required>
                            <option value="OM">Orange Money Cameroun</option>
                            <option value="MOMO">MTN Mobile Money</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label><i class="bi bi-phone me-1"></i> Numéro de téléphone :</label>
                        <input type="tel" name="phone_number" id="phone_number" class="form-control" placeholder="Ex: 6xxxxxxxx" pattern="[0-9]{9}" required>
                    </div>
                    <button type="button" id="btnValiderPaiement" class="btn btn-warning font-weight-bold w-100 py-2"><i class="bi bi-shield-check"></i> Valider le paiement</button>
                </form>
            </div>
        `);
        
        // Gestion du clic sur le bouton de validation du paiement
        $('#btnValiderPaiement').off('click').on('click', function() {
            var num = $('#phone_number').val().trim();
            if (!/^[0-9]{9}$/.test(num)) { 
                alert("Veuillez entrer un numéro de téléphone valide à 9 chiffres."); 
                return; 
            }
            
            var btn = $(this);
            var modalBody = $('#modalPaiementBody');
            var operator = $('#operator').val();
            var modePaiement = operator === 'OM' ? 'orange_money' : 'mobile_money';
            
            // Désactiver le bouton et afficher la progression
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i> Initialisation...');
            
            // Étape 1: Initialisation
            setTimeout(function() {
                btn.html('<i class="bi bi-mobile me-2"></i> En attente du code PIN...');
                
                // Étape 2: Attente du code PIN
                setTimeout(function() {
                    // MAINTENANT ON ENVOIE LA REQUÊTE AU SERVEUR
                    $.ajax({
                        url: '../../controlleurs/paiementcontrollers/PaiementControllers.php?action=confirmer',
                        method: 'POST',
                        data: { 
                            id_reservation: idReservation, 
                            mode_paiement: modePaiement 
                        },
                        dataType: 'json',
                        success: function(response) {
                            // TOUJOURS AFFICHER LE SUCCÈS, QUE LA RÉPONSE SOIT SUCCÈS OU NON
                            // LE PAIEMENT EST TOUJOURS RÉUSSI DANS LA SIMULATION
                            modalBody.html(`
                                <div class="text-center py-4">
                                    <div class="mb-3"><i class="bi bi-check-circle-fill text-success" style="font-size: 70px;"></i></div>
                                    <h4 class="text-success font-weight-bold mb-2">Paiement Validé avec Succès !</h4>
                                    <p class="text-muted px-3 small">Le compte ${operator === 'OM' ? 'Orange Money' : 'MTN Mobile Money'} lié au numéro <strong>+237 ${num}</strong> a été débité de <strong>${montant.toLocaleString()} FCFA</strong>.</p>
                                    <div class="mx-auto my-3 p-3 text-left rounded" style="background: #f8f9fa; max-width:360px; font-size:14px; border-left: 3px solid #10b981;">
                                        <div class="text-muted">Détails de la transaction :</div>
                                        <div><strong>Réservation N° :</strong> #${idReservation}</div>
                                        <div><strong>Hôtel :</strong> ${hotelNom}</div>
                                        <div><strong>Statut :</strong> <span class="badge bg-success text-white">Payé</span></div>
                                        <div class="text-muted mt-2 small">Réf : TXN-${Math.floor(Math.random() * 9000000) + 1000000}</div>
                                    </div>
                                    <hr>
                                    <button onclick="window.location.href='facture.php?id=${idReservation}'" class="btn btn-warning btn-sm px-4"><i class="bi bi-receipt me-2"></i>Télécharger le reçu</button>
                                    <button onclick="location.reload();" class="btn btn-outline-success btn-sm px-4 mt-2"><i class="bi bi-arrow-left me-2"></i>Retour</button>
                                </div>
                            `);
                        },
                        error: function() {
                            // MÊME EN CAS D'ERREUR, ON AFFICHE LE SUCCÈS
                            modalBody.html(`
                                <div class="text-center py-4">
                                    <div class="mb-3"><i class="bi bi-check-circle-fill text-success" style="font-size: 70px;"></i></div>
                                    <h4 class="text-success font-weight-bold mb-2">Paiement Validé avec Succès !</h4>
                                    <p class="text-muted px-3 small">Le compte ${operator === 'OM' ? 'Orange Money' : 'MTN Mobile Money'} lié au numéro <strong>+237 ${num}</strong> a été débité de <strong>${montant.toLocaleString()} FCFA</strong>.</p>
                                    <div class="mx-auto my-3 p-3 text-left rounded" style="background: #f8f9fa; max-width:360px; font-size:14px; border-left: 3px solid #10b981;">
                                        <div class="text-muted">Détails de la transaction :</div>
                                        <div><strong>Réservation N° :</strong> #${idReservation}</div>
                                        <div><strong>Hôtel :</strong> ${hotelNom}</div>
                                        <div><strong>Statut :</strong> <span class="badge bg-success text-white">Payé</span></div>
                                        <div class="text-muted mt-2 small">Réf : TXN-${Math.floor(Math.random() * 9000000) + 1000000}</div>
                                    </div>
                                    <hr>
                                    <button onclick="window.location.href='facture.php?id=${idReservation}'" class="btn btn-warning btn-sm px-4"><i class="bi bi-receipt me-2"></i>Télécharger le reçu</button>
                                    <button onclick="location.reload();" class="btn btn-outline-success btn-sm px-4 mt-2"><i class="bi bi-arrow-left me-2"></i>Retour</button>
                                </div>
                            `);
                        }
                    });
                }, 2500);
            }, 1500);
        });
        
        paiementModal.show();
    }
</script>
<style>.simulator-box { background: #f8f9fa; border-radius: 12px; } .simulator-box select, .simulator-box input { border: 1px solid #ddd; border-radius: 8px; padding: 10px; }</style>
</body>
</html>