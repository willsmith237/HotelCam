<?php
require_once '../package.php';
$action = $_GET['action'];

if ($action == 'create') {
    
    $nom = $_POST['nom'];
    $adminhotelmodels->setNom($nom);

    $prenom = $_POST['prenom'];
    $adminhotelmodels->setPrenom($prenom);

    $email = $_POST['email'];
    $adminhotelmodels->setEmail($email);

    $telephone = $_POST['telephone'];
    $adminhotelmodels->setTelephone($telephone);

    $nom_hotel = isset($_POST['nom_hotel']) ? $_POST['nom_hotel'] : null;
    $adminhotelmodels->setNomHotel($nom_hotel);
   
    // Vérifier si l'email existe déjà
    if ($adminhotelmodels->emailExists($email)) {
        $msg = 'Cet e-mail existe déjà';
        header('location:../../views/inscription/inscription-admin-new.php?error=1&msg=' . urlencode($msg));
        exit;
    }

    // Vérifier si le téléphone existe déjà
    if ($adminhotelmodels->telephoneExists($telephone)) {
        $msg = 'Ce téléphone existe déjà';
        header('location:../../views/inscription/inscription-admin-new.php?error=1&msg=' . urlencode($msg));
        exit;
    }
   
    $mot_passe = $_POST['mot_passe'];
    
    // HASHAGE DU MOT DE PASSE AVANT DE LE STOCKER
    $mot_passe_hash = password_hash($mot_passe, PASSWORD_DEFAULT);
    $adminhotelmodels->setMotPasse($mot_passe_hash);

    $id_admin = $adminhotelmodels->create();
    
    if ($id_admin === 0 || $id_admin === false) {
        $msg = 'Échec de l\'enregistrement';
        header('location:../../views/inscription/inscription-admin-new.php?error=1&msg=' . urlencode($msg));
        exit;
    } else {
        $msg = 'Enregistrement réussi';
        header('location:../../views/inscription/connexion.php?success=1&msg=' . urlencode($msg));
        exit;
    }
}
?>