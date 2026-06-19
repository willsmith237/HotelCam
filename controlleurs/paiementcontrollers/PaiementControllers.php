<?php
// controlleurs/paiement/PaiementControllers.php
session_start();
require_once __DIR__ . '/../package.php';

class PaiementControllers {
    
    public static function getTempsRestant() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'client') {
            echo json_encode(['success' => false, 'seconds' => 0]);
            exit;
        }
        
        $id_reservation = isset($_POST['id_reservation']) ? intval($_POST['id_reservation']) : 0;
        if (!$id_reservation) {
            echo json_encode(['success' => false, 'seconds' => 0]);
            exit;
        }
        
        $reservationModel = new ReservationModels();
        $seconds = $reservationModel->getTempsRestantEnSecondes($id_reservation);
        
        echo json_encode(['success' => true, 'seconds' => $seconds]);
        exit;
    }
    
    public static function confirmerPaiement() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'client') {
            echo json_encode(['success' => false, 'message' => 'Non autorisé']);
            exit;
        }
        
        $id_reservation = isset($_POST['id_reservation']) ? intval($_POST['id_reservation']) : 0;
        $mode_paiement = isset($_POST['mode_paiement']) ? $_POST['mode_paiement'] : '';
        
        if (!$id_reservation) {
            echo json_encode(['success' => false, 'message' => 'ID de réservation invalide']);
            exit;
        }
        
        $reservationModel = new ReservationModels();
        $reservation = $reservationModel->find($id_reservation);
        
        if (!$reservation) {
            echo json_encode(['success' => false, 'message' => 'Réservation non trouvée']);
            exit;
        }
        
        if ($reservation->id_client != $_SESSION['user']['id']) {
            echo json_encode(['success' => false, 'message' => 'Cette réservation ne vous appartient pas']);
            exit;
        }
        
        if ($reservation->statut != 'acceptee') {
            echo json_encode(['success' => false, 'message' => 'Cette réservation n\'est pas en attente de paiement']);
            exit;
        }
        
        // Vérifier que le délai n'est pas expiré
        if (!empty($reservation->date_validation)) {
            $dateValidation = new DateTime($reservation->date_validation);
            $now = new DateTime();
            $diff = $dateValidation->diff($now);
            $minutesEcoulees = ($diff->i) + ($diff->h * 60);
            
            if ($minutesEcoulees >= 15) {
                $reservationModel->marquerExpire($id_reservation);
                echo json_encode(['success' => false, 'message' => 'Le délai de paiement de 15 minutes est expiré']);
                exit;
            }
        }
        
        // Récupérer l'id_hotel pour la notification
        $ligneModel = new LigneReservationModels();
        $lignes = $ligneModel->findByReservation($id_reservation);
        $id_hotel = null;
        foreach ($lignes as $ligne) {
            $espaceModel = new EspaceModels();
            $espace = $espaceModel->find($ligne->id_espace);
            if ($espace && $espace->id_hotel) {
                $id_hotel = $espace->id_hotel;
                break;
            }
        }
        
        $result = $reservationModel->updatePaiement($id_reservation, 'paye');
        
        if ($result) {
            // Mettre à jour la table paiement
            $paiementModel = new PaiementModels();
            $paiement = $paiementModel->findByReservation($id_reservation);
            
            if ($paiement) {
                $statement = "UPDATE paiement SET mode_paiement = ?, statut_paiement = 1, date_paiement = NOW() WHERE id_reservation = ?";
                $con = new Connexion();
                $con->request($statement, null, array($mode_paiement, $id_reservation));
            }
            
            // ========== NOTIFICATIONS ==========
            $notificationModel = new NotificationModels();
            
            // 1. Notification pour le CLIENT : paiement confirmé
            $notificationModel->create(
                'Paiement confirmé',
                'Votre paiement pour la réservation N° ' . $id_reservation . ' a été confirmé avec succès. Votre réservation est maintenant confirmée.',
                'paiement',
                $_SESSION['user']['id'],
                $id_hotel,
                $id_reservation,
                null
            );
            
            // 2. Notification pour l'EMPLOYÉ : paiement reçu
            $notificationModel->create(
                'Paiement reçu',
                'Le client a effectué le paiement pour la réservation N° ' . $id_reservation . '.',
                'paiement',
                null,
                $id_hotel,
                $id_reservation,
                null
            );
            
            echo json_encode(['success' => true, 'message' => 'Paiement confirmé avec succès']);
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la confirmation du paiement']);
            exit;
        }
    }
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'temps_restant') {
    PaiementControllers::getTempsRestant();
} elseif ($action == 'confirmer') {
    PaiementControllers::confirmerPaiement();
}
?>