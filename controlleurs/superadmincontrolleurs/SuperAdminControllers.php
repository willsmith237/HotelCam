<?php
// controlleurs/super_admin/SuperAdminControllers.php
session_start();
require_once __DIR__ . '/../package.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'create') {
    
    // Vérifier si tous les champs sont remplis
    if (empty($_POST['nom']) || empty($_POST['prenom']) || empty($_POST['email']) || 
        empty($_POST['telephone']) || empty($_POST['mot_passe']) || empty($_POST['confirmer_mot_passe'])) {
        $_SESSION['error'] = 'Tous les champs sont obligatoires';
        header('Location: ../../views/inscription/inscription-super-admin.php');
        exit;
    }
    
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $mot_passe = $_POST['mot_passe'];
    $confirmer_mot_passe = $_POST['confirmer_mot_passe'];
    
    // Validation du format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Format d\'email invalide';
        header('Location: ../../views/inscription/inscription-super-admin.php');
        exit;
    }
    
    // Validation du téléphone
    if (!preg_match('/^[0-9]{9,15}$/', $telephone)) {
        $_SESSION['error'] = 'Numéro de téléphone invalide (9 à 15 chiffres)';
        header('Location: ../../views/inscription/inscription-super-admin.php');
        exit;
    }
    
    // Validation du mot de passe
    if (strlen($mot_passe) < 6) {
        $_SESSION['error'] = 'Le mot de passe doit contenir au moins 6 caractères';
        header('Location: ../../views/inscription/inscription-super-admin.php');
        exit;
    }
    
    // Vérifier si les mots de passe correspondent
    if ($mot_passe !== $confirmer_mot_passe) {
        $_SESSION['error'] = 'Les mots de passe ne correspondent pas';
        header('Location: ../../views/inscription/inscription-super-admin.php');
        exit;
    }
    
    $superAdminModel = new SuperAdminModels();
    
    // Vérifier si l'email existe déjà
    if ($superAdminModel->emailExists($email)) {
        $_SESSION['error'] = 'Cet email est déjà utilisé';
        header('Location: ../../views/inscription/inscription-super-admin.php');
        exit;
    }
    
    // Vérifier si le téléphone existe déjà
    if ($superAdminModel->telephoneExists($telephone)) {
        $_SESSION['error'] = 'Ce numéro de téléphone est déjà utilisé';
        header('Location: ../../views/inscription/inscription-super-admin.php');
        exit;
    }
    
    // Hachage du mot de passe
    $mot_passe_hash = password_hash($mot_passe, PASSWORD_DEFAULT);
    
    // Remplir le modèle
    $superAdminModel->setNom($nom);
    $superAdminModel->setPrenom($prenom);
    $superAdminModel->setEmail($email);
    $superAdminModel->setTelephone($telephone);
    $superAdminModel->setMotPasse($mot_passe_hash);
    
    // Créer le super admin
    $id_super = $superAdminModel->create();
    
    if ($id_super === false || $id_super === 0) {
        $_SESSION['error'] = 'Erreur lors de la création du compte';
        header('Location: ../../views/inscription/inscription-super-admin.php');
        exit;
    } else {
        $_SESSION['success'] = 'Compte super administrateur créé avec succès ! Vous pouvez maintenant vous connecter.';
        header('Location: ../../views/inscription/connexion.php?success=1');
        exit;
    }
}
?>