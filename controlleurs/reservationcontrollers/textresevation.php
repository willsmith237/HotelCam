<?php
// controlleurs/reservation/ReservationControllers.php
session_start();
require_once __DIR__ . '/../package.php';

class ReservationControllers {
    
    /**
     * Afficher le formulaire de réservation pour un espace
     */
    /**
 * Afficher le formulaire de réservation pour un espace
 */
public static function showForm() {
    if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'client') {
        header('Location: ../../views/inscription/connexion.php?error=1&msg=Veuillez vous connecter');
        exit;
    }
    
    $id_espace = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id_espace === 0) {
        header('Location: ../../views/client/client.php?error=1&msg=Espace invalide');
        exit;
    }
    
    // Récupérer les informations de l'espace
    $espaceModel = new EspaceModels();
    $espace = $espaceModel->find($id_espace);
    
    if (!$espace) {
        header('Location: ../../views/client/client.php?error=1&msg=Espace non trouvé');
        exit;
    }
    
    // Récupérer le type d'espace et son prix
    $type = '';
    $numero = '';
    $prix = 0;
    
    $chambreModel = new ChambreModels();
    $chambre = $chambreModel->findByEspace($id_espace);
    if (is_object($chambre)) {
        $type = 'chambre';
        $numero = $chambre->numero;
        $prix = $chambre->prix;
    }
    
    $salleModel = new SalleModels();
    $salle = $salleModel->findByEspace($id_espace);
    if (is_object($salle)) {
        $type = 'salle';
        $numero = $salle->numero;
        $prix = $salle->prix;
    }
    
    $tableModel = new TableRestaurantModels();
    $table = $tableModel->findByEspace($id_espace);
    if (is_object($table)) {
        $type = 'table';
        $numero = $table->numero_table;
        $prix = 5000;
    }
    
    // Récupérer les périodes déjà réservées pour cet espace
    $periodesReservees = self::getPeriodesReservees($id_espace);
    
    // Inclure la vue du formulaire
    include '../../views/client/formulaire-reservation.php';
    exit;
}
    
    /**
     * Récupérer les périodes déjà réservées pour un espace
     */
    private static function getPeriodesReservees($id_espace) {
        $statement = "SELECT r.date_arrive, r.date_depart 
                      FROM reservation r
                      INNER JOIN ligne_reservation lr ON r.id_reservation = lr.id_reservation
                      WHERE lr.id_espace = ? 
                      AND r.statut IN ('en_attente', 'acceptee')
                      AND r.statut_reservation = 1";
        
        $con = new Connexion();
        $result = $con->reponse($statement, false, array($id_espace));
        return $result ? $result : [];
    }
    
    /**
     * Enregistrer une réservation
     */
    public static function store() {
        // Vérifier l'authentification
        if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'client') {
            $_SESSION['error'] = 'Veuillez vous connecter';
            header('Location: ../../views/inscription/connexion.php');
            exit;
        }
        
        $id_client = $_SESSION['user']['id'];
        
        // Récupérer les données du formulaire
        $id_espace = isset($_POST['id_espace']) ? intval($_POST['id_espace']) : 0;
        $date_arrive = isset($_POST['date_arrive']) ? $_POST['date_arrive'] : '';
        $date_depart = isset($_POST['date_depart']) ? $_POST['date_depart'] : '';
        $mode_paiement = isset($_POST['mode_paiement']) ? $_POST['mode_paiement'] : '';
        
        // Validation des champs
        if ($id_espace === 0 || empty($date_arrive) || empty($date_depart)) {
            $_SESSION['error'] = 'Tous les champs sont obligatoires';
            header('Location: ../../views/client/formulaire-reservation.php?id=' . $id_espace);
            exit;
        }
        
        // Vérifier que la date d'arrivée est postérieure à aujourd'hui
        $aujourdhui = date('Y-m-d');
        if ($date_arrive < $aujourdhui) {
            $_SESSION['error'] = 'La date d\'arrivée ne peut pas être antérieure à aujourd\'hui';
            header('Location: ../../views/client/formulaire-reservation.php?id=' . $id_espace);
            exit;
        }
        
        // Vérifier que la date de départ est postérieure à la date d'arrivée
        if ($date_depart <= $date_arrive) {
            $_SESSION['error'] = 'La date de départ doit être postérieure à la date d\'arrivée';
            header('Location: ../../views/client/formulaire-reservation.php?id=' . $id_espace);
            exit;
        }
        
        // Vérifier si l'espace existe et est disponible
        $espaceModel = new EspaceModels();
        $espace = $espaceModel->find($id_espace);
        
        if (!$espace || $espace->statut !== 'disponible') {
            $_SESSION['error'] = 'Cet espace n\'est plus disponible';
            header('Location: ../../views/client/client.php');
            exit;
        }
        
        // Vérifier les conflits de période
        $conflit = self::verifierConflitPeriode($id_espace, $date_arrive, $date_depart);
        
        if ($conflit['conflit']) {
            $_SESSION['error'] = $conflit['message'];
            $_SESSION['periodes_reservees'] = $conflit['periodes'];
            header('Location: ../../views/client/formulaire-reservation.php?id=' . $id_espace);
            exit;
        }
        
        // Récupérer le prix
        $prix = self::getPrixEspace($id_espace);
        
        // Calculer le nombre de jours
        $date1 = new DateTime($date_arrive);
        $date2 = new DateTime($date_depart);
        $nbJours = $date1->diff($date2)->days;
        if ($nbJours <= 0) $nbJours = 1;
        
        // Calculer le prix total
        $prix_total = $prix * $nbJours;
        
        // 1. Créer la réservation
        $reservationModel = new ReservationModels();
        $reservationModel->setDateReservation(date('Y-m-d H:i:s'));
        $reservationModel->setDateArrive($date_arrive);
        $reservationModel->setDateDepart($date_depart);
        $reservationModel->setStatut('en_attente');
        $reservationModel->setIdClient($id_client);
        
        $id_reservation = $reservationModel->create();
        
        if (!$id_reservation) {
            $_SESSION['error'] = 'Erreur lors de la création de la réservation';
            header('Location: ../../views/client/formulaire-reservation.php?id=' . $id_espace);
            exit;
        }
        
        // 2. Créer la ligne de réservation
        $ligneModel = new LigneReservationModels();
        $ligneModel->setPrixTotal($prix_total);
        $ligneModel->setIdEspace($id_espace);
        $ligneModel->setIdReservation($id_reservation);
        $ligneModel->create();
        
        // 3. Créer le paiement
        $paiementModel = new PaiementModels();
        $paiementModel->setMontant($prix_total);
        $paiementModel->setDatePaiement(date('Y-m-d'));
        $paiementModel->setModePaiement($mode_paiement);
        $paiementModel->setIdReservation($id_reservation);
        $paiementModel->create();
        
        // 4. Bloquer l'espace si la date d'arrivée est aujourd'hui ou passée
        if ($date_arrive <= $aujourdhui) {
            $espaceModel->updateStatut($id_espace, 'occupe');
        }
        
        $_SESSION['success'] = 'Réservation effectuée avec succès. En attente de validation.';
        header('Location: ../../views/client/mes-reservations.php');
        exit;
    }
    
    /**
     * Vérifier les conflits de période pour un espace
     */
    private static function verifierConflitPeriode($id_espace, $date_arrive, $date_depart) {
        $periodes = self::getPeriodesReservees($id_espace);
        $conflit = false;
        $message = '';
        $periodesListe = [];
        
        foreach ($periodes as $periode) {
            $debutReserve = $periode->date_arrive;
            $finReserve = $periode->date_depart;
            
            // Vérifier si les périodes se chevauchent
            if (($date_arrive < $finReserve) && ($date_depart > $debutReserve)) {
                $conflit = true;
                $periodesListe[] = [
                    'debut' => date('d/m/Y', strtotime($debutReserve)),
                    'fin' => date('d/m/Y', strtotime($finReserve))
                ];
            }
        }
        
        if ($conflit) {
            $message = 'Désolé, cet espace est déjà réservé sur les périodes suivantes : ';
            foreach ($periodesListe as $p) {
                $message .= "\n- du " . $p['debut'] . " au " . $p['fin'];
            }
            $message .= "\n\nVeuillez choisir d'autres dates.";
        }
        
        return [
            'conflit' => $conflit,
            'message' => $message,
            'periodes' => $periodesListe
        ];
    }
    
    /**
     * Récupérer le prix d'un espace
     */
    private static function getPrixEspace($id_espace) {
        $chambreModel = new ChambreModels();
        $chambre = $chambreModel->findByEspace($id_espace);
        if ($chambre) return $chambre->prix;
        
        $salleModel = new SalleModels();
        $salle = $salleModel->findByEspace($id_espace);
        if ($salle) return $salle->prix;
        
        return 5000; // Prix par défaut pour une table
    }
    /**
 * Accepter une réservation (pour l'employeur)
 */
public static function accepter() {
    if (!isset($_SESSION['user']) || ($_SESSION['user']['type'] !== 'admin' && $_SESSION['user']['type'] !== 'employe')) {
        header('Location: ../../views/inscription/connexion.php?error=1&msg=Accès non autorisé');
        exit;
    }
    
    $id_reservation = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $id_employer = $_SESSION['user']['id'];
    $employer_nom = $_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom'];
    
    if ($id_reservation === 0) {
        header('Location: ../../views/employe/reservations.php?error=1&msg=ID invalide');
        exit;
    }
    
    $reservationModel = new ReservationModels();
    $reservation = $reservationModel->find($id_reservation);
    
    if (!$reservation) {
        header('Location: ../../views/employe/reservations.php?error=1&msg=Réservation non trouvée');
        exit;
    }
    
    // Mettre à jour le statut, la date de validation et le statut paiement
    $result = $reservationModel->accepterReservation($id_reservation, $id_employer);
    
    if ($result) {
        // Bloquer définitivement l'espace
        $ligneModel = new LigneReservationModels();
        $lignes = $ligneModel->findByReservation($id_reservation);
        
        $espaceModel = new EspaceModels();
        foreach ($lignes as $ligne) {
            $espaceModel->updateStatut($ligne->id_espace, 'occupe');
        }
        
        // Créer une notification pour le client avec le délai de 15 minutes
        $notificationModel = new NotificationModels();
        $notificationModel->create(
            'Réservation acceptée',
            'Votre réservation a été acceptée par ' . $employer_nom . '. Vous avez 15 minutes pour effectuer le paiement.',
            'reservation',
            $reservation->id_client,
            null,
            $id_reservation
        );
        
        header('Location: ../../views/employe/reservations.php?success=1&msg=Réservation acceptée par ' . $employer_nom);
        exit;
    } else {
        header('Location: ../../views/employe/reservations.php?error=1&msg=Erreur lors de l\'acceptation');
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
            header('Location: ../../views/employe/reservations.php?error=1&msg=ID invalide');
            exit;
        }
        
        if (empty($motif)) {
            $_SESSION['error'] = 'Veuillez fournir un motif de refus';
            header('Location: ../../views/employe/reservations.php?error=1&msg=Motif requis');
            exit;
        }
        
        $reservationModel = new ReservationModels();
        $reservation = $reservationModel->find($id_reservation);
        
        if (!$reservation) {
            header('Location: ../../views/employe/reservations.php?error=1&msg=Réservation non trouvée');
            exit;
        }
        
        // Mettre à jour le statut
        $reservationModel->updateStatut($id_reservation, 'refusee');
        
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
        
        header('Location: ../../views/employe/reservations.php?success=1&msg=Réservation refusée');
        exit;
    }
}

// Routage
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'form':
        ReservationControllers::showForm();
        break;
    case 'store':
        ReservationControllers::store();
        break;
    case 'accepter':
        ReservationControllers::accepter();
        break;
    case 'refuser':
        ReservationControllers::refuser();
        break;
    default:
        header('Location: ../../views/client/client.php');
        exit;
}
?>