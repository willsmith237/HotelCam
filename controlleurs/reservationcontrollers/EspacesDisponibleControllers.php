<?php
// controlleurs/reservation/EspacesDisponiblesControllers.php
session_start();

// Activer l'affichage des erreurs pour le debug (à supprimer après)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Définir l'en-tête JSON
header('Content-Type: application/json');

// Vérifier la session
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Session non trouvée, veuillez vous reconnecter']);
    exit;
}

if ($_SESSION['user']['type'] !== 'client') {
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé, type: ' . $_SESSION['user']['type']]);
    exit;
}

// Inclure les modèles avec les bons chemins
require_once __DIR__ . '/../../controlleurs/package.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'get') {
    try {
        $hotelModel = new HotelModels();
        $hotels = $hotelModel->findAll();
        
        if (!$hotels) {
            echo json_encode(['success' => true, 'data' => [], 'message' => 'Aucun hôtel trouvé']);
            exit;
        }
        
        $result = [];
        foreach ($hotels as $hotel) {
            $espaceModel = new EspaceModels();
            $espaces = $espaceModel->findDisponiblesByHotel($hotel->id_hotel);
            
            if ($espaces && count($espaces) > 0) {
                $result[] = [
                    'hotel' => $hotel,
                    'espaces' => $espaces
                ];
            }
        }
        
        echo json_encode(['success' => true, 'data' => $result]);
        exit;
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
        exit;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Action non valide: ' . $action]);
    exit;
}
?>

