<?php
require_once '../package.php';

$clientmodels = new ClientModels();

$action = $_GET['action'];

if ($action == 'create') {
    
    $nom = $_POST['nom'];
    $clientmodels->setNom($nom);

    $prenom = $_POST['prenom'];
    $clientmodels->setPrenom($prenom);

    $email = $_POST['email'];
    $clientmodels->setEmail($email);

    $telephone = $_POST['telephone'];
    $clientmodels->setTelephone($telephone);

    // Vérifier si l'email existe déjà
    if ($clientmodels->emailExists($email)) {
        $msg = 'Cet e-mail existe déjà';
        header('location:../../views/inscription/inscription-client-new.php?error=1&msg=' . urlencode($msg));
        exit;
    }

    // Vérifier si le téléphone existe déjà - CORRECTION DU MESSAGE
    if ($clientmodels->telephoneExists($telephone)) {
        $msg = 'Ce numéro de téléphone existe déjà'; // CORRIGÉ
        header('location:../../views/inscription/inscription-client-new.php?error=1&msg=' . urlencode($msg));
        exit;
    }
   
    $mot_passe = $_POST['mot_passe'];
    $clientmodels->setMotPasse($mot_passe);

    $id_client = $clientmodels->create();

    if ($id_client === 0 || $id_client === false) {
        $msg = 'Échec de l\'enregistrement';
        header('location:../../views/inscription/inscription-client-new.php?error=1&msg=' . urlencode($msg));
        exit;
    } else {
        $msg = 'Enregistrement réussi';
        header('location:../../views/inscription/connexion.php?success=1&msg=' . urlencode($msg));
        exit;
    }
}
?>