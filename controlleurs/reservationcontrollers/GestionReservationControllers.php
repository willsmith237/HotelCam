<?php
// controlleurs/reservation/GestionReservationControllers.php
session_start();
require_once __DIR__ . '/../package.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

// Accepter une réservation
if ($action == 'accepter') {
    if (!isset($_SESSION['user']) || ($_SESSION['user']['type'] !== 'admin' && $_SESSION['user']['type'] !== 'employe')) {
        header('location:../../views/inscription/connexion.php?error=1&msg=Accès non autorisé');
        exit;
    }
    
    $id_reservation = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $id_hotel = $_SESSION['user']['id_hotel'];
    
    if ($id_reservation === 0) {
        header('location:../../views/employe/reservations.php?error=1&msg=ID invalide');
        exit;
    }
    
    $reservationModel = new ReservationModels();
    $reservation = $reservationModel->find($id_reservation);
    
    if (!$reservation) {
        header('location:../../views/employe/reservations.php?error=1&msg=Réservation non trouvée');
        exit;
    }
    
    // Mettre à jour le statut
    $result = $reservationModel->updateStatut($id_reservation, 'acceptee');
    
    if ($result !== false) {
        // Créer une notification pour le client
        $notificationModel = new NotificationModels();
        $notificationModel->create(
            'Réservation acceptée',
            'Votre réservation a été acceptée. Veuillez procéder au paiement dans les 15 minutes.',
            'reservation',
            $reservation->id_client,
            $id_hotel,
            $id_reservation
        );
        
        header('location:../../views/employe/reservations.php?success=1&msg=Réservation acceptée');
        exit;
    } else {
        header('location:../../views/employe/reservations.php?error=1&msg=Erreur lors de l\'acceptation');
        exit;
    }
}

// Refuser une réservation
if ($action == 'refuser') {
    if (!isset($_SESSION['user']) || ($_SESSION['user']['type'] !== 'admin' && $_SESSION['user']['type'] !== 'employe')) {
        header('location:../../views/inscription/connexion.php?error=1&msg=Accès non autorisé');
        exit;
    }
    
    $id_reservation = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $message_refus = isset($_POST['message_refus']) ? trim($_POST['message_refus']) : '';
    $id_hotel = $_SESSION['user']['id_hotel'];
    
    if ($id_reservation === 0) {
        header('location:../../views/employe/reservations.php?error=1&msg=ID invalide');
        exit;
    }
    
    if (empty($message_refus)) {
        header('location:../../views/employe/reservations.php?error=1&msg=Veuillez fournir une raison du refus');
        exit;
    }
    
    $reservationModel = new ReservationModels();
    $reservation = $reservationModel->find($id_reservation);
    
    if (!$reservation) {
        header('location:../../views/employe/reservations.php?error=1&msg=Réservation non trouvée');
        exit;
    }
    
    // Annuler la réservation et libérer les espaces
    $result = $reservationModel->annulerReservation($id_reservation);
    
    if ($result !== false) {
        // Créer une notification pour le client avec le message de refus
        $notificationModel = new NotificationModels();
        $notificationModel->create(
            'Réservation refusée',
            'Votre réservation a été refusée pour la raison suivante : ' . $message_refus,
            'reservation',
            $reservation->id_client,
            $id_hotel,
            $id_reservation
        );
        
        header('location:../../views/employe/reservations.php?success=1&msg=Réservation refusée');
        exit;
    } else {
        header('location:../../views/employe/reservations.php?error=1&msg=Erreur lors du refus');
        exit;
    }
}
?>