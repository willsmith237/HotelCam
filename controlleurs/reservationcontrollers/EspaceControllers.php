<?php
// controlleurs/espace/EspaceControllers.php
require_once __DIR__ . '/../package.php';

// IMPORTANT : Instancier les modèles AVANT de les utiliser
$espaceModel = new EspaceModels();
$chambreModel = new ChambreModels();
$salleModel = new SalleModels();
$tableModel = new TableRestaurantModels();

$action = isset($_GET['action']) ? $_GET['action'] : '';

// =============================================
// AJOUTER UNE CHAMBRE (avec gestion d'image améliorée)
// =============================================
if ($action == 'createchambre') {
    session_start();
    
    // Vérifier l'authentification
    if (!isset($_SESSION['user']) || ($_SESSION['user']['type'] !== 'admin' && $_SESSION['user']['type'] !== 'employe')) {
        header('location:../../views/inscription/connexion.php?error=1&msg=Accès non autorisé');
        exit;
    }
    
    // Récupérer l'id_hotel de l'utilisateur connecté
    $id_hotel = $_SESSION['user']['id_hotel'];
    $nom_hotel = $_SESSION['user']['nom_hotel'];
    
    // VALIDATION DES EXTENSIONS ET TAILLE DE L'IMAGE
    $extensions = array('png', 'jpeg', 'jpg', 'webp');
    if (!empty($_FILES['images']['name'])) {
        $image = $_FILES['images'];
        $fileName = explode('.', $image['name']);
        $extension = strtolower(end($fileName));
        
        if (!in_array($extension, $extensions)) {
            $msg = 'Erreur sur l\'image: extensions autorisées png, jpeg, jpg, webp';
            header('location:../../views/employer/ajouter-chambre.php?error=1&msg=' . urlencode($msg));
            exit;
        }
        
        if ($image['size'] > 31414112) { // 30MB max
            $msg = 'Erreur sur l\'image: taille maximale 30 Mo';
            header('location:../../views/employer/ajouter-chambre.php?error=1&msg=' . urlencode($msg));
            exit;
        }
    }
    
    // Validation des champs
    if (empty($_POST['numero']) || empty($_POST['prix']) || empty($_POST['type_chambre'])) {
        header('location:../../views/employer/ajouter-chambre.php?error=1&msg=Tous les champs sont obligatoires');
        exit;
    }
    
    // 1. Créer l'espace avec statut "disponible"
    $espaceModel = new EspaceModels();
    $espaceModel->setStatut('disponible');
    $espaceModel->setIdHotel($id_hotel);
    $id_espace = $espaceModel->create();
    
    if ($id_espace === false || $id_espace === 0) {
        header('location:../../views/employer/ajouter-chambre.php?error=1&msg=Erreur lors de la création de l\'espace');
        exit;
    }
    
    // 2. Créer la chambre liée à l'espace
    $chambreModel = new ChambreModels();
    $chambreModel->setNumero($_POST['numero']);
    $chambreModel->setPrix($_POST['prix']);
    $chambreModel->setStatuts('disponible');
    $chambreModel->setTypeChambre($_POST['type_chambre']);
    $chambreModel->setIdEspace($id_espace);
    
    // Gestion de l'image - Création de la chambre SANS image d'abord
    $id_chambre = $chambreModel->createchambre();
    
    if ($id_chambre === false || $id_chambre === 0) {
        // Si échec, supprimer l'espace créé
        $espaceModel->delete($id_espace);
        header('location:../../views/employer/ajouter-chambre.php?error=1&msg=Erreur lors de l\'ajout de la chambre');
        exit;
    }
    
    // Gestion de l'upload de l'image APRÈS la création de la chambre
    if (!empty($_FILES['images']['name'])) {
        $image = $_FILES['images'];
        $fileName = explode('.', $image['name']);
        $extension = strtolower(end($fileName));
        
        // Génération du nom de fichier
        $imageName = 'chambre_' . $id_chambre . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $nom_hotel) . '.' . $extension;
        
        // Chemin de destination
        $uploadDir = '../../assets/images/chambres/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Mettre à jour la base de données avec le nom de l'image
        $chambreModel->setIdChambre($id_chambre);
        $chambreModel->setImages($imageName);
        $resultLogo = $chambreModel->InsertLogo();
        
        if ($resultLogo != 0) {
            move_uploaded_file($image['tmp_name'], $uploadDir . $imageName);
        }
    }
    
    header('location:../../views/employer/employer.php?page=liste-chambres.php');
    exit;
}

// =============================================
// AJOUTER UNE SALLE (avec gestion d'image améliorée)
// =============================================
if ($action == 'createsalle') {
    session_start();
    
    if (!isset($_SESSION['user']) || ($_SESSION['user']['type'] !== 'admin' && $_SESSION['user']['type'] !== 'employe')) {
        header('location:../../views/inscription/connexion.php?error=1&msg=Accès non autorisé');
        exit;
    }
    
    $id_hotel = $_SESSION['user']['id_hotel'];
    $nom_hotel = $_SESSION['user']['nom_hotel'];
    
    // VALIDATION DES EXTENSIONS ET TAILLE DE L'IMAGE
    $extensions = array('png', 'jpeg', 'jpg', 'webp');
    if (!empty($_FILES['images']['name'])) {
        $image = $_FILES['images'];
        $fileName = explode('.', $image['name']);
        $extension = strtolower(end($fileName));
        
        if (!in_array($extension, $extensions)) {
            $msg = 'Erreur sur l\'image: extensions autorisées png, jpeg, jpg, webp';
            header('location:../../views/employer/ajouter-salle.php?error=1&msg=' . urlencode($msg));
            exit;
        }
        
        if ($image['size'] > 31414112) {
            $msg = 'Erreur sur l\'image: taille maximale 30 Mo';
            header('location:../../views/employer/ajouter-salle.php?error=1&msg=' . urlencode($msg));
            exit;
        }
    }
    
    if (empty($_POST['numero']) || empty($_POST['prix']) || empty($_POST['type_salle']) || empty($_POST['categorie'])) {
        header('location:../../views/employer/ajouter-salle.php?error=1&msg=Tous les champs sont obligatoires');
        exit;
    }
    
    // 1. Créer l'espace
    $espaceModel = new EspaceModels();
    $espaceModel->setStatut('disponible');
    $espaceModel->setIdHotel($id_hotel);
    $id_espace = $espaceModel->create();
    
    if ($id_espace === false || $id_espace === 0) {
        header('location:../../views/employer/ajouter-salle.php?error=1&msg=Erreur lors de la création de l\'espace');
        exit;
    }
    
    // 2. Créer la salle
    $salleModel = new SalleModels();
    $salleModel->setNumero($_POST['numero']);
    $salleModel->setPrix($_POST['prix']);
    $salleModel->setStatuts('disponible');
    $salleModel->setTypeSalle($_POST['type_salle']);
    $salleModel->setCategorie($_POST['categorie']);
    $salleModel->setIdEspace($id_espace);
    
    $id_salle = $salleModel->createsalle();
    
    if ($id_salle === false || $id_salle === 0) {
        $espaceModel->delete($id_espace);
        header('location:../../views/employer/ajouter-salle.php?error=1&msg=Erreur lors de l\'ajout de la salle');
        exit;
    }
    
    // Gestion de l'upload de l'image APRÈS la création de la salle
    if (!empty($_FILES['images']['name'])) {
        $image = $_FILES['images'];
        $fileName = explode('.', $image['name']);
        $extension = strtolower(end($fileName));
        
        $imageName = 'salle_' . $id_salle . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $nom_hotel) . '.' . $extension;
        
        $uploadDir = '../../assets/images/salles/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $salleModel->setIdSalle($id_salle);
        $salleModel->setImages($imageName);
        $resultLogo = $salleModel->InsertLogo();
        
        if ($resultLogo != 0) {
            move_uploaded_file($image['tmp_name'], $uploadDir . $imageName);
        }
    }
    
    header('location:../../views/employer/employer.php?page=liste-salle.php');
    exit;
}

// =============================================
// AJOUTER UNE TABLE (avec gestion d'image améliorée)
// =============================================
if ($action == 'createtable') {
    session_start();
    
    if (!isset($_SESSION['user']) || ($_SESSION['user']['type'] !== 'admin' && $_SESSION['user']['type'] !== 'employe')) {
        header('location:../../views/inscription/connexion.php?error=1&msg=Accès non autorisé');
        exit;
    }
    
    $id_hotel = $_SESSION['user']['id_hotel'];
    $nom_hotel = $_SESSION['user']['nom_hotel'];
    
    // VALIDATION DES EXTENSIONS ET TAILLE DE L'IMAGE
    $extensions = array('png', 'jpeg', 'jpg', 'webp');
    if (!empty($_FILES['images']['name'])) {
        $image = $_FILES['images'];
        $fileName = explode('.', $image['name']);
        $extension = strtolower(end($fileName));
        
        if (!in_array($extension, $extensions)) {
            $msg = 'Erreur sur l\'image: extensions autorisées png, jpeg, jpg, webp';
            header('location:../../views/employer/ajouter-table.php?error=1&msg=' . urlencode($msg));
            exit;
        }
        
        if ($image['size'] > 31414112) {
            $msg = 'Erreur sur l\'image: taille maximale 30 Mo';
            header('location:../../views/employer/ajouter-table.php?error=1&msg=' . urlencode($msg));
            exit;
        }
    }
    
    if (empty($_POST['numero_table'])) {
        header('location:../../views/employer/ajouter-table.php?error=1&msg=Le numéro de table est obligatoire');
        exit;
    }
    
    // 1. Créer l'espace
    $espaceModel = new EspaceModels();
    $espaceModel->setStatut('disponible');
    $espaceModel->setIdHotel($id_hotel);
    $id_espace = $espaceModel->create();
    
    if ($id_espace === false || $id_espace === 0) {
        header('location:../../views/employer/ajouter-table.php?error=1&msg=Erreur lors de la création de l\'espace');
        exit;
    }
    
    // 2. Créer la table
    $tableModel = new TableRestaurantModels();
    $tableModel->setNumeroTable($_POST['numero_table']);
    $tableModel->setIdEspace($id_espace);
    
    $id_table = $tableModel->createtable();
    
    if ($id_table === false || $id_table === 0) {
        $espaceModel->delete($id_espace);
        header('location:../../views/employer/ajouter-table.php?error=1&msg=Erreur lors de l\'ajout de la table');
        exit;
    }
    
    // Gestion de l'upload de l'image APRÈS la création de la table
    if (!empty($_FILES['images']['name'])) {
        $image = $_FILES['images'];
        $fileName = explode('.', $image['name']);
        $extension = strtolower(end($fileName));
        
        $imageName = 'table_' . $id_table . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $nom_hotel) . '.' . $extension;
        
        $uploadDir = '../../assets/images/tables/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $tableModel->setIdTable($id_table);
        $tableModel->setImages($imageName);
        $resultLogo = $tableModel->InsertLogo();
        
        if ($resultLogo != 0) {
            move_uploaded_file($image['tmp_name'], $uploadDir . $imageName);
        }
    }
    
    header('location:../../views/employer/employer.php?page=liste-table.php');
    exit;
}

// Si aucune action reconnue
header('location:../../views/employer/employer.php?page=container.php');
exit;
?>