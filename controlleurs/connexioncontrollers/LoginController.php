<?php
session_start();
require_once __DIR__ . '/../package.php';

class LoginController {
    private $adminModel;
    private $clientModel;
    private $employerModel;
    private $superAdminModel; // Nouveau
    
    public function __construct() {
        $this->adminModel = new AdminHotelModels();
        $this->clientModel = new ClientModels();
        $this->employerModel = new EmployerModels();
        $this->superAdminModel = new SuperAdminModels(); // Nouveau
    }
    
    /**
     * Authentifie un utilisateur automatiquement et le redirige vers son interface
     */
    public function authenticate() {
        // Vérifier si la requête est en POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithError('Méthode non autorisée', '../../views/inscription/connexion.php');
            return;
        }
        
        // Récupérer et nettoyer les données
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $mot_passe = isset($_POST['mot_passe']) ? trim($_POST['mot_passe']) : '';
        
        // Validation des champs
        if (empty($email) || empty($mot_passe)) {
            $this->redirectWithError('Veuillez renseigner votre email et votre mot de passe', '../../views/inscription/connexion.php');
            return;
        }
        
        // Validation du format email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->redirectWithError('Format d\'email invalide', '../../views/inscription/connexion.php');
            return;
        }
        
        // Authentification automatique - recherche dans tous les types
        $user = $this->authenticateUser($email, $mot_passe);
        
        // Si authentification réussie
        if ($user !== null) {
            $this->createSession($user);
            $this->redirectToDashboard($user);
            return;
        }
        
        // Échec de l'authentification
        $this->redirectWithError('Email ou mot de passe incorrect', '../../views/inscription/connexion.php');
    }
    
    /**
     * Authentification automatique - recherche dans tous les types d'utilisateurs
     */
    private function authenticateUser($email, $mot_passe) {
        // 1. Essayer de trouver un SUPER ADMIN
        $superAdmin = $this->authenticateSuperAdmin($email, $mot_passe);
        if ($superAdmin !== null) {
            return $superAdmin;
        }
        
        // 2. Essayer de trouver un ADMIN
        $admin = $this->authenticateAdmin($email, $mot_passe);
        if ($admin !== null) {
            return $admin;
        }
        
        // 3. Essayer de trouver un EMPLOYÉ
        $employer = $this->authenticateEmployer($email, $mot_passe);
        if ($employer !== null) {
            return $employer;
        }
        
        // 4. Essayer de trouver un CLIENT
        $client = $this->authenticateClient($email, $mot_passe);
        if ($client !== null) {
            return $client;
        }
        
        return null;
    }
    
    /**
     * Authentification Super Admin
     */
    private function authenticateSuperAdmin($email, $mot_passe) {
        // Vérifier si l'email existe
        if ($this->superAdminModel->emailExists($email)) {
            // Récupérer les infos complètes du super admin
            $superAdmin = $this->superAdminModel->findByEmail($email);
            
            if ($superAdmin && $superAdmin->statut_super_admin == 1 && password_verify($mot_passe, $superAdmin->mot_passe)) {
                return [
                    'type' => 'super_admin',
                    'id' => $superAdmin->id_super,
                    'nom' => $superAdmin->nom,
                    'prenom' => $superAdmin->prenom,
                    'email' => $superAdmin->email,
                    'telephone' => $superAdmin->telephone,
                    'statut' => $superAdmin->statut_super_admin,
                    'data' => $superAdmin
                ];
            }
        }
        return null;
    }
    
    /**
     * Authentification Client
     */
    private function authenticateClient($email, $mot_passe) {
        // Vérifier si l'email existe
        if ($this->clientModel->emailExists($email)) {
            // Récupérer les infos complètes du client
            $client = $this->clientModel->findByEmail($email);
            
            if ($client && $client->statut_client == 1 && password_verify($mot_passe, $client->mot_passe)) {
                return [
                    'type' => 'client',
                    'id' => $client->id_client,
                    'nom' => $client->nom,
                    'prenom' => $client->prenom,
                    'email' => $client->email,
                    'telephone' => $client->telephone,
                    'statut' => $client->statut_client,
                    'data' => $client
                ];
            }
        }
        return null;
    }
    
    /**
     * Authentification Admin Hôtel
     */
    private function authenticateAdmin($email, $mot_passe) {
        // Récupérer l'admin par email
        $admin = $this->adminModel->findByEmail($email);
        
        if ($admin && $admin->statut_admin_hotel == 1) {
            if (password_verify($mot_passe, $admin->mot_passe)) {
                // Récupérer les infos de l'hôtel associé
                $hotel = $this->adminModel->getHotelById($admin->id_hotel);
                
                return [
                    'type' => 'admin',
                    'id' => $admin->id_admin,
                    'nom' => $admin->nom,
                    'prenom' => $admin->prenom,
                    'email' => $admin->email,
                    'telephone' => $admin->telephone,
                    'id_hotel' => $admin->id_hotel,
                    'nom_hotel' => $hotel ? $hotel->nom_hotel : null,
                    'statut' => $admin->statut_admin_hotel,
                    'data' => $admin
                ];
            }
        }
        return null;
    }
    
    /**
     * Authentification Employé
     */
    private function authenticateEmployer($email, $mot_passe) {
        // Récupérer l'employé par email
        $employer = $this->employerModel->findByEmail($email);
        
        if ($employer && $employer->statut_employer == 1) {
            if (password_verify($mot_passe, $employer->mot_passe)) {
                // Récupérer les infos de l'hôtel associé
                $hotel = $this->employerModel->getHotelById($employer->id_hotel);
                
                return [
                    'type' => 'employe',
                    'id' => $employer->id_employer,
                    'nom' => $employer->nom,
                    'prenom' => $employer->prenom,
                    'email' => $employer->email,
                    'telephone' => $employer->telephone,
                    'fonction' => $employer->fonction,
                    'id_hotel' => $employer->id_hotel,
                    'nom_hotel' => $hotel ? $hotel->nom_hotel : null,
                    'statut' => $employer->statut_employer,
                    'data' => $employer
                ];
            }
        }
        return null;
    }
    
    /**
     * Crée la session utilisateur
     */
    private function createSession($user) {
        // Nettoyer l'ancienne session
        $_SESSION = array();
        
        // Détruire l'ancien cookie de session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Régénérer l'ID de session pour la sécurité
        session_regenerate_id(true);
        
        // Variables communes à tous les utilisateurs
        $_SESSION['user'] = [
            'id' => $user['id'],
            'type' => $user['type'],
            'nom' => $user['nom'],
            'prenom' => $user['prenom'],
            'email' => $user['email'],
            'telephone' => $user['telephone'],
            'is_logged_in' => true,
            'login_time' => time(),
            'ip_address' => $_SERVER['REMOTE_ADDR']
        ];
        
        // Variables spécifiques selon le type
        switch ($user['type']) {
            case 'client':
                $_SESSION['user']['client_data'] = $user['data'];
                break;
                
            case 'admin':
                $_SESSION['user']['id_hotel'] = $user['id_hotel'];
                $_SESSION['user']['nom_hotel'] = $user['nom_hotel'];
                $_SESSION['user']['is_admin'] = true;
                break;
                
            case 'employe':
                $_SESSION['user']['id_hotel'] = $user['id_hotel'];
                $_SESSION['user']['nom_hotel'] = $user['nom_hotel'];
                $_SESSION['user']['fonction'] = $user['fonction'];
                $_SESSION['user']['is_employe'] = true;
                break;
                
            case 'super_admin':
                $_SESSION['user']['is_super_admin'] = true;
                break;
        }
    }
    
    /**
     * Redirige vers le tableau de bord approprié
     */
    private function redirectToDashboard($user) {
        switch ($user['type']) {
            case 'client':
                $redirectUrl = '../../views/client/client.php';
                break;
            case 'admin':
                $redirectUrl = '../../views/admin_hotel/admin-hotel.php';
                break;
            case 'employe':
                $redirectUrl = '../../views/employer/employer.php';
                break;
            case 'super_admin':
                $redirectUrl = '../../views/super_admin/super-admin-hotel.php';
                break;
            default:
                $redirectUrl = '../../views/inscription/connexion.php';
                break;
        }
        
        header('Location: ' . $redirectUrl);
        exit;
    }
    
    /**
     * Redirige avec un message d'erreur
     */
    private function redirectWithError($message, $redirectUrl) {
        $_SESSION['login_error'] = $message;
        header('Location: ' . $redirectUrl . '?error=1&msg=' . urlencode($message));
        exit;
    }
    
    /**
     * Déconnexion
     */
    public function logout() {
        // Détruire la session
        $_SESSION = array();
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
        
        // Rediriger vers la page de connexion
        header('Location: ../../views/inscription/connexion.php?logout=1');
        exit;
    }
}

// Traitement de la requête
$action = isset($_GET['action']) ? $_GET['action'] : '';

$loginController = new LoginController();

if ($action === 'login') {
    $loginController->authenticate();
} elseif ($action === 'logout') {
    $loginController->logout();
} else {
    header('Location: ../../views/inscription/connexion.php');
    exit;
}
?>