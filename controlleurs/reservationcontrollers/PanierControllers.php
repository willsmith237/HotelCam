<?php
// controlleurs/reservation/PanierControllers.php
session_start();
require_once __DIR__ . '/../package.php';

class PanierControllers {
    
    // Ajouter un espace au panier
    public static function ajouter() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'client') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Non autorisé']);
            exit;
        }
        
        $id_espace = isset($_POST['id_espace']) ? intval($_POST['id_espace']) : 0;
        $date_arrive = isset($_POST['date_arrive']) ? $_POST['date_arrive'] : '';
        $date_depart = isset($_POST['date_depart']) ? $_POST['date_depart'] : '';
        $quantite = isset($_POST['quantite']) ? intval($_POST['quantite']) : 1;
        
        if (!$id_espace || !$date_arrive || !$date_depart) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Données invalides']);
            exit;
        }
        
        // Récupérer les infos de l'espace
        $espaceModel = new EspaceModels();
        $espace = $espaceModel->find($id_espace);
        
        if (!$espace || $espace->statut !== 'disponible') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Cet espace n\'est plus disponible']);
            exit;
        }
        
        // Récupérer le prix
        $prix = 0;
        $type = '';
        $nom = '';
        
        $chambreModel = new ChambreModels();
        $chambre = $chambreModel->findByEspace($id_espace);
        if ($chambre) {
            $prix = $chambre->prix;
            $type = 'chambre';
            $nom = 'Chambre ' . $chambre->numero . ' (' . $chambre->type_chambre . ')';
        }
        
        $salleModel = new SalleModels();
        $salle = $salleModel->findByEspace($id_espace);
        if ($salle) {
            $prix = $salle->prix;
            $type = 'salle';
            $nom = 'Salle ' . $salle->numero . ' (' . $salle->type_salle . ')';
        }
        
        $tableModel = new TableRestaurantModels();
        $table = $tableModel->findByEspace($id_espace);
        if ($table) {
            $prix = 5000; // Prix par défaut pour une table
            $type = 'table';
            $nom = 'Table n°' . $table->numero_table;
        }
        
        // Calcul du prix total (prix * quantite * nombre de jours)
        $date1 = new DateTime($date_arrive);
        $date2 = new DateTime($date_depart);
        $nbJours = $date1->diff($date2)->days;
        if ($nbJours <= 0) $nbJours = 1;
        
        $prix_total = $prix * $quantite * $nbJours;
        
        // Ajouter au panier
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
            $_SESSION['panier']['items'] = [];
            $_SESSION['panier']['date_arrive'] = $date_arrive;
            $_SESSION['panier']['date_depart'] = $date_depart;
        }
        
        // Vérifier si les dates sont cohérentes
        if ($_SESSION['panier']['date_arrive'] != $date_arrive || $_SESSION['panier']['date_depart'] != $date_depart) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Les dates doivent être identiques pour toutes les réservations du panier']);
            exit;
        }
        
        // Ajouter l'item
        $item = [
            'id_espace' => $id_espace,
            'type' => $type,
            'nom' => $nom,
            'prix_unitaire' => $prix,
            'quantite' => $quantite,
            'nb_jours' => $nbJours,
            'prix_total' => $prix_total,
            'date_arrive' => $date_arrive,
            'date_depart' => $date_depart
        ];
        
        $_SESSION['panier']['items'][$id_espace] = $item;
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Ajouté au panier', 'panier' => $_SESSION['panier']]);
        exit;
    }
    
    // Retirer du panier
    public static function retirer() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'client') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Non autorisé']);
            exit;
        }
        
        $id_espace = isset($_POST['id_espace']) ? intval($_POST['id_espace']) : 0;
        
        if (isset($_SESSION['panier']['items'][$id_espace])) {
            unset($_SESSION['panier']['items'][$id_espace]);
        }
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Retiré du panier', 'panier' => $_SESSION['panier']]);
        exit;
    }
    
    // Valider la réservation
    public static function valider() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'client') {
            header('Location: ../../views/inscription/connexion.php?error=1&msg=Veuillez vous connecter');
            exit;
        }
        
        if (!isset($_SESSION['panier']) || empty($_SESSION['panier']['items'])) {
            header('Location: ../../views/client/panier.php?error=1&msg=Votre panier est vide');
            exit;
        }
        
        $id_client = $_SESSION['user']['id'];
        $date_arrive = $_SESSION['panier']['date_arrive'];
        $date_depart = $_SESSION['panier']['date_depart'];
        $date_reservation = date('Y-m-d');
        
        // 1. Créer la réservation
        $reservationModel = new ReservationModels();
        $reservationModel->setDateReservation($date_reservation);
        $reservationModel->setDateArrive($date_arrive);
        $reservationModel->setDateDepart($date_depart);
        $reservationModel->setStatut('en_attente');
        $reservationModel->setIdClient($id_client);
        
        $id_reservation = $reservationModel->create();
        
        if (!$id_reservation) {
            header('Location: ../../views/client/panier.php?error=1&msg=Erreur lors de la création de la réservation');
            exit;
        }
        
        // 2. Ajouter les lignes de réservation et mettre à jour les statuts des espaces
        $ligneModel = new LigneReservationModels();
        $espaceModel = new EspaceModels();
        $prix_total_global = 0;
        
        foreach ($_SESSION['panier']['items'] as $item) {
            // Ajouter la ligne
            $ligneModel->setNombreEspace($item['quantite']);
            $ligneModel->setPrixTotal($item['prix_total']);
            $ligneModel->setIdEspace($item['id_espace']);
            $ligneModel->setIdReservation($id_reservation);
            $ligneModel->create();
            
            // Mettre à jour le statut de l'espace
            $espaceModel->updateStatut($item['id_espace'], 'occupe');
            
            $prix_total_global += $item['prix_total'];
        }
        
        // 3. Créer le paiement (en attente)
        $paiementModel = new PaiementModels();
        $paiementModel->setMontant($prix_total_global);
        $paiementModel->setDatePaiement(date('Y-m-d'));
        $paiementModel->setModePaiement('en_attente');
        $paiementModel->setIdReservation($id_reservation);
        $paiementModel->create();
        
        // 4. Vider le panier
        unset($_SESSION['panier']);
        
        // 5. Rediriger vers la facture
        header('Location: ../../views/client/facture.php?id_reservation=' . $id_reservation);
        exit;
    }
    
    // Obtenir le contenu du panier
    public static function getPanier() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'client') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Non autorisé']);
            exit;
        }
        
        $panier = isset($_SESSION['panier']) ? $_SESSION['panier'] : ['items' => [], 'date_arrive' => '', 'date_depart' => ''];
        
        // Calculer le total
        $total = 0;
        foreach ($panier['items'] as $item) {
            $total += $item['prix_total'];
        }
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'panier' => $panier, 'total' => $total]);
        exit;
    }
}

// Routage
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'ajouter':
        PanierControllers::ajouter();
        break;
    case 'retirer':
        PanierControllers::retirer();
        break;
    case 'valider':
        PanierControllers::valider();
        break;
    case 'get':
        PanierControllers::getPanier();
        break;
    default:
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Action non valide']);
        break;
}
?>