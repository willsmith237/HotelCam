<?php
// views/client/dashboard.php
require_once '../../config/check_session.php';

// Vérifier que l'utilisateur est bien un client
requireUserType('client');

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Client</title>
</head>
<body>
    <h1>Bienvenue <?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></h1>
    <p>Email : <?php echo htmlspecialchars($user['email']); ?></p>
    
    <a href="../../controllers/LoginController.php?action=logout">Déconnexion</a>
</body>
</html>