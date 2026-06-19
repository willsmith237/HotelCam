<?php
// config/check_session.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user']) || !$_SESSION['user']['is_logged_in']) {
    header('Location: ../views/inscription/connexion.php?error=1&msg=Veuillez vous connecter');
    exit;
}

// Vérifier la durée de session (8 heures max)
$max_session_time = 8 * 60 * 60; // 8 heures
if (isset($_SESSION['user']['login_time']) && (time() - $_SESSION['user']['login_time'] > $max_session_time)) {
    session_destroy();
    header('Location: ../views/inscription/connexion.php?error=1&msg=Votre session a expiré');
    exit;
}

// Vérifier l'adresse IP (optionnel - sécurité)
if ($_SESSION['user']['ip_address'] !== $_SERVER['REMOTE_ADDR']) {
    session_destroy();
    header('Location: ../views/inscription/connexion.php?error=1&msg=Sécurité : Session invalide');
    exit;
}

// Vérifier le type d'utilisateur et rediriger si accès non autorisé
function requireUserType($allowedTypes) {
    if (!in_array($_SESSION['user']['type'], (array)$allowedTypes)) {
        header('Location: ../views/inscription/access-denied.php');
        exit;
    }
}

// Fonction pour récupérer les infos utilisateur
function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

// Fonction pour vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user']) && $_SESSION['user']['is_logged_in'];
}

// Fonction pour vérifier si c'est un admin hôtel
function isAdmin() {
    return isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin';
}

// Fonction pour vérifier si c'est un employé
function isEmploye() {
    return isset($_SESSION['user']) && $_SESSION['user']['type'] === 'employe';
}

// Fonction pour vérifier si c'est un client
function isClient() {
    return isset($_SESSION['user']) && $_SESSION['user']['type'] === 'client';
}

// ============= NOUVEAU : SUPER ADMIN =============

// Fonction pour vérifier si c'est un super admin
function isSuperAdmin() {
    return isset($_SESSION['user']) && $_SESSION['user']['type'] === 'super_admin';
}

// Fonction pour vérifier si l'utilisateur est super admin ou admin
function isAdminOrSuperAdmin() {
    return isset($_SESSION['user']) && ($_SESSION['user']['type'] === 'admin' || $_SESSION['user']['type'] === 'super_admin');
}

// Fonction pour vérifier si l'utilisateur est super admin, admin ou employé
function isStaff() {
    return isset($_SESSION['user']) && in_array($_SESSION['user']['type'], ['super_admin', 'admin', 'employe']);
}
?>