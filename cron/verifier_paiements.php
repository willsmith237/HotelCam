<?php
// À exécuter toutes les minutes via cron
require_once __DIR__ . '/../config/package.php';

$reservationModel = new ReservationModels();
$notificationModel = new NotificationModels();

// Récupérer les réservations acceptées depuis plus de 15 minutes sans paiement
$statement = "SELECT r.* FROM reservation r 
              WHERE r.statut = 'acceptee' 
              AND r.statut_paiement = 'en_attente'
              AND r.date_validation <= DATE_SUB(NOW(), INTERVAL 15 MINUTE)";
$con = new Connexion();
$reservations = $con->reponse($statement, false);

if ($reservations) {
    foreach ($reservations as $reservation) {
        // Marquer comme expirée et libérer les espaces
        $reservationModel->marquerExpire($reservation->id_reservation);
        
        // Notifier le client
        $notificationModel->create(
            'Réservation expirée',
            'Le délai de paiement de 15 minutes a expiré. Votre réservation a été annulée.',
            'systeme',
            $reservation->id_client,
            null,
            $reservation->id_reservation
        );
    }
}
?>