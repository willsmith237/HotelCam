<?php
// controlleurs/employercontrollers/EmployerControllers.php
require_once __DIR__ . '/../package.php';

// Initialiser le modèle
$employermodels = new EmployerModels();

$action = isset($_GET['action']) ? $_GET['action'] : '';

// ==================== AJOUTER UN EMPLOYÉ ====================
if ($action == 'create') {
    
    // Vérifier que l'admin est connecté
    session_start();
    if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'admin') {
        header('location:../../views/inscription/connexion.php?error=1&msg=Accès non autorisé');
        exit;
    }

    // Récupérer l'id_hotel de l'admin connecté
    $id_hotel = $_SESSION['user']['id_hotel'];
    
    // Validation des champs
    if (empty($_POST['nom']) || empty($_POST['prenom']) || empty($_POST['email']) || 
        empty($_POST['telephone']) || empty($_POST['fonction']) || empty($_POST['mot_passe'])) {
        $msg = 'Tous les champs sont obligatoires';
        header('location:../../views/admin_hotel/add-employer.php?error=1&msg=' . urlencode($msg));
        exit;
    }
    
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $fonction = trim($_POST['fonction']);
    $mot_passe = $_POST['mot_passe'];
    
    // Validation du format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = 'Format d\'email invalide';
        header('location:../../views/admin_hotel/add-employer.php?error=1&msg=' . urlencode($msg));
        exit;
    }
    
    // Validation du téléphone
    if (!preg_match('/^[0-9]{9,15}$/', $telephone)) {
        $msg = 'Numéro de téléphone invalide (9 à 15 chiffres)';
        header('location:../../views/admin_hotel/add-employer.php?error=1&msg=' . urlencode($msg));
        exit;
    }
    
    // Validation du mot de passe (minimum 6 caractères)
    if (strlen($mot_passe) < 6) {
        $msg = 'Le mot de passe doit contenir au moins 6 caractères';
        header('location:../../views/admin_hotel/add-employer.php?error=1&msg=' . urlencode($msg));
        exit;
    }
    
    // Vérifier si l'email existe déjà
    if ($employermodels->emailExists($email)) {
        $msg = 'Cet e-mail existe déjà';
        header('location:../../views/admin_hotel/add-employer.php?error=1&msg=' . urlencode($msg));
        exit;
    }
    
    // Vérifier si le téléphone existe déjà
    if ($employermodels->telephoneExists($telephone)) {
        $msg = 'Ce numéro de téléphone existe déjà';
        header('location:../../views/admin_hotel/add-employer.php?error=1&msg=' . urlencode($msg));
        exit;
    }
    
    // Hachage du mot de passe
    $mot_passe_hash = password_hash($mot_passe, PASSWORD_DEFAULT);
    
    // Remplir le modèle avec les données
    $employermodels->setNom($nom);
    $employermodels->setPrenom($prenom);
    $employermodels->setEmail($email);
    $employermodels->setTelephone($telephone);
    $employermodels->setFonction($fonction);
    $employermodels->setMotPasse($mot_passe_hash);
    $employermodels->setIdHotel($id_hotel);
    
    // Créer l'employé
    $id_employer = $employermodels->create();
    
    if ($id_employer === false || $id_employer === 0) {
        $msg = 'Échec de l\'enregistrement de l\'employé';
        header('location:../../views/admin_hotel/add-employer.php?error=1&msg=' . urlencode($msg));
        exit;
    } else {
        $msg = 'Employé ajouté avec succès !';
        header('location:../../views/admin_hotel/liste-employers.php?success=1&msg=' . urlencode($msg));
        exit;
    }
}

// ==================== MODIFIER UN EMPLOYÉ ====================
if ($action == 'edit') {
    session_start();
    if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'admin') {
        header('location:../../views/inscription/connexion.php?error=1&msg=Accès non autorisé');
        exit;
    }
    
    $id_employer = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id_employer === 0) {
        header('location:../../views/admin_hotel/liste-employers.php?error=1&msg=ID invalide');
        exit;
    }
    
    // Récupérer les données du formulaire
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $fonction = trim($_POST['fonction']);
    $mot_passe = isset($_POST['mot_passe']) ? trim($_POST['mot_passe']) : '';
    $id_hotel = $_SESSION['user']['id_hotel'];
    
    // Validation
    if (empty($nom) || empty($prenom) || empty($email) || empty($telephone) || empty($fonction)) {
        $msg = 'Tous les champs sont obligatoires';
        header('location:../../views/admin_hotel/modifier-employer.php?id=' . $id_employer . '&error=1&msg=' . urlencode($msg));
        exit;
    }
    
    // Vérifier si l'email existe déjà pour un autre employé
    $existingEmployer = $employermodels->findByEmail($email);
    if ($existingEmployer && $existingEmployer->id_employer != $id_employer) {
        $msg = 'Cet e-mail est déjà utilisé par un autre employé';
        header('location:../../views/admin_hotel/modifier-employer.php?id=' . $id_employer . '&error=1&msg=' . urlencode($msg));
        exit;
    }
    
    // Hachage du mot de passe si fourni
    $mot_passe_hash = null;
    if (!empty($mot_passe)) {
        if (strlen($mot_passe) < 6) {
            $msg = 'Le mot de passe doit contenir au moins 6 caractères';
            header('location:../../views/admin_hotel/modifier-employer.php?id=' . $id_employer . '&error=1&msg=' . urlencode($msg));
            exit;
        }
        $mot_passe_hash = password_hash($mot_passe, PASSWORD_DEFAULT);
    }
    
    // Mettre à jour l'employé
    $result = $employermodels->update($id_employer, $nom, $prenom, $email, $fonction, $telephone, $mot_passe_hash, $id_hotel);
    
    if ($result === false) {
        $msg = 'Erreur lors de la modification';
        header('location:../../views/admin_hotel/modifier-employer.php?id=' . $id_employer . '&error=1&msg=' . urlencode($msg));
        exit;
    } else {
        $msg = 'Employé modifié avec succès';
        header('location:../../views/admin_hotel/liste-employers.php?success=1&msg=' . urlencode($msg));
        exit;
    }
}

// ==================== SUPPRIMER UN EMPLOYÉ ====================
if ($action == 'delete') {
    session_start();
    if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'admin') {
        header('location:../../views/inscription/connexion.php?error=1&msg=Accès non autorisé');
        exit;
    }
    
    $id_employer = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id_employer === 0) {
        header('location:../../views/admin_hotel/liste-employers.php?error=1&msg=ID invalide');
        exit;
    }
    
    // Supprimer l'employé (soft delete)
    $result = $employermodels->delete($id_employer);
    
    if ($result === false) {
        header('location:../../views/admin_hotel/liste-employers.php?error=1&msg=Erreur lors de la suppression');
        exit;
    } else {
        header('location:../../views/admin_hotel/liste-employers.php?success=1&msg=Employé supprimé avec succès');
        exit;
    }
}
?>