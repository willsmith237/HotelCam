<?php
// controlleurs/reservationcontrollers/ReservationControllers.php
session_start();
require_once __DIR__ . '/../package.php';

class ReservationControllers {
    
    /**
     * Accepter une réservation (pour l'employeur)
     */
    public static function accepter() {
        // Vérifier que l'utilisateur est admin ou employé
        if (!isset($_SESSION['user']) || ($_SESSION['user']['type'] !== 'admin' && $_SESSION['user']['type'] !== 'employe')) {
            header('Location: ../../views/inscription/connexion.php?error=1&msg=Accès non autorisé');
            exit;
        }
        
        $id_reservation = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $employer_nom = $_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom'];
        
        if ($id_reservation === 0) {
            header('Location: ../../views/admin_hotel/reservations0.0.php?error=1&msg=ID invalide');
            exit;
        }
        
        $reservationModel = new ReservationModels();
        $reservation = $reservationModel->find($id_reservation);
        
        if (!$reservation) {
            header('Location: ../../views/admin_hotel/reservations0.0.php?error=1&msg=Réservation non trouvée');
            exit;
        }
        
        // Mettre à jour le statut
        $result = $reservationModel->updateStatut($id_reservation, 'acceptee');
        
        if ($result) {
            // Stocker le nom de l'employé dans la session pour cette réservation
            if (!isset($_SESSION['reservations_validees'])) {
                $_SESSION['reservations_validees'] = [];
            }
            $_SESSION['reservations_validees'][$id_reservation] = [
                'employer_nom' => $employer_nom,
                'date_validation' => date('Y-m-d H:i:s')
            ];
            
            // Bloquer définitivement l'espace
            $ligneModel = new LigneReservationModels();
            $lignes = $ligneModel->findByReservation($id_reservation);
            
            $espaceModel = new EspaceModels();
            foreach ($lignes as $ligne) {
                $espaceModel->updateStatut($ligne->id_espace, 'occupe');
            }
            
            // Créer une notification pour le client
            $notificationModel = new NotificationModels();
            $notificationModel->create(
                'Réservation acceptée',
                'Votre réservation a été acceptée par ' . $employer_nom . '.',
                'reservation',
                $reservation->id_client,
                null,
                $id_reservation
            );
            
            header('Location: ../../views/admin_hotel/reservations0.0.php?success=1&msg=Réservation acceptée par ' . $employer_nom);
            exit;
        } else {
            header('Location: ../../views/admin_hotel/reservations0.0.php?error=1&msg=Erreur lors de l\'acceptation');
            exit;
        }
    }
    
    /**
     * Refuser une réservation (pour l'employeur)
     */
    public static function refuser() {
        if (!isset($_SESSION['user']) || ($_SESSION['user']['type'] !== 'admin' && $_SESSION['user']['type'] !== 'employe')) {
            header('Location: ../../views/inscription/connexion.php?error=1&msg=Accès non autorisé');
            exit;
        }
        
        $id_reservation = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $motif = isset($_POST['motif']) ? trim($_POST['motif']) : '';
        
        if ($id_reservation === 0) {
            header('Location: ../../views/admin_hotel/reservations0.0.php?error=1&msg=ID invalide');
            exit;
        }
        
        if (empty($motif)) {
            header('Location: ../../views/admin_hotel/reservations0.0.php?error=1&msg=Veuillez fournir un motif de refus');
            exit;
        }
        
        $reservationModel = new ReservationModels();
        $reservation = $reservationModel->find($id_reservation);
        
        if (!$reservation) {
            header('Location: ../../views/admin_hotel/reservations0.0.php?error=1&msg=Réservation non trouvée');
            exit;
        }
        
        // Mettre à jour le statut
        $result = $reservationModel->updateStatut($id_reservation, 'refusee');
        
        if ($result) {
            // Libérer l'espace
            $ligneModel = new LigneReservationModels();
            $lignes = $ligneModel->findByReservation($id_reservation);
            
            $espaceModel = new EspaceModels();
            foreach ($lignes as $ligne) {
                $espaceModel->updateStatut($ligne->id_espace, 'disponible');
            }
            
            // Créer une notification pour le client avec le motif
            $notificationModel = new NotificationModels();
            $notificationModel->create(
                'Réservation refusée',
                'Votre réservation a été refusée pour le motif suivant : ' . $motif,
                'reservation',
                $reservation->id_client,
                null,
                $id_reservation
            );
            
            header('Location: ../../views/admin_hotel/reservations0.0.php?success=1&msg=Réservation refusée');
            exit;
        } else {
            header('Location: ../../views/admin_hotel/reservations0.0.php?error=1&msg=Erreur lors du refus');
            exit;
        }
    }

    // Ajouter dans ReservationControllers.php
    public static function clearValidations() {
        if (isset($_SESSION['reservations_validees'])) {
            unset($_SESSION['reservations_validees']);
        }
        header('Location: ../../views/admin_hotel/reservations0.0.php');
        exit;
    }
}

// Routage
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'accepter') {
    ReservationControllers::accepter();
} elseif ($action == 'refuser') {
    ReservationControllers::refuser();
} else {
    header('Location: ../../views/admin_hotel/reservations0.0.php');
    exit;
}
?>