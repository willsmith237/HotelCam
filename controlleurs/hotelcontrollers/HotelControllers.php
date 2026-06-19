<?php
require_once '../package.php';

$hotelmodels = new HotelModels();

$action = $_GET['action'];

if ($action == 'create') {
    
    $extensions = array('png', 'jpeg', 'jpg', 'webp', 'pdf');
    
    // Validation du fichier
    if (!empty($_FILES['documents']['name'])) {
        $logo = $_FILES['documents'];
        $fileName = explode('.', $logo['name']);
        $extension = strtolower(end($fileName));
        
        if (!in_array($extension, $extensions)) {
            $msg = 'Erreur sur le document: extensions autorisées png, jpeg, jpg, webp, pdf';
            header('location:../../views/inscription/inscription-hotel-new.php?error=1&msg=' . urlencode($msg));
            exit;
        }
        
        if ($logo['size'] > 104857600) { // 100MB
            $msg = 'Erreur sur le document: taille maximale 100 Mo';
            header('location:../../views/inscription/inscription-hotel-new.php?error=1&msg=' . urlencode($msg));
            exit;
        }
    }
    
    $nom_hotel = $_POST['nom_hotel'];
    $hotelmodels->setNomHotel($nom_hotel);

    $nombre_etoile = $_POST['nombre_etoile'];
    $hotelmodels->setNombreEtoile($nombre_etoile);

    $region = $_POST['region'];
    $hotelmodels->setRegion($region);

    $ville = $_POST['ville'];
    $hotelmodels->setVille($ville);

    $nombre_chambre = $_POST['nombre_chambre'];
    $hotelmodels->setNombreChambre($nombre_chambre);

    // Vérifier si le nom de l'hôtel existe déjà
    if ($hotelmodels->nomhotelExists($nom_hotel)) {
        $msg = 'Ce nom d\'hôtel existe déjà';
        header('location:../../views/inscription/inscription-hotel-new.php?error=1&msg=' . urlencode($msg));
        exit;
    }
   
    $id_hotel = $hotelmodels->create();

    if ($id_hotel === 0 || $id_hotel === false) {
        $msg = 'Échec de l\'enregistrement de l\'hôtel';
        header('location:../../views/inscription/inscription-hotel-new.php?error=1&msg=' . urlencode($msg));
        exit;
    }
    
    // Gestion de l'upload du document
    if (!empty($_FILES['documents']['name'])) {
        $logo = $_FILES['documents'];
        $fileName = explode('.', $logo['name']);
        $extension = strtolower(end($fileName));
        
        // Génération du nom de fichier
        $logoName = 'Hotel_' . $id_hotel . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $nom_hotel) . '.' . $extension;
        
        $hotelmodels->setDocuments($logoName);
        $hotelmodels->setIdHotel($id_hotel);
        $resultLogo = $hotelmodels->InsertLogo();

        if ($resultLogo != 0) {
            move_uploaded_file($logo['tmp_name'], '../../assets/document/' . $logoName);
        }
    }
    
    $msg = 'Hôtel enregistré avec succès';
    // Rediriger vers la création de l'admin de l'hôtel avec l'id_hotel
    header('location:../../views/inscription/inscription-admin-new.php?success=1&id_hotel=' . $id_hotel . '&msg=' . urlencode($msg));
    exit;
}
?>