<?php
// views/inscription/access-denied.php
session_start();

// Récupérer les infos utilisateur si disponible
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
$user_type = $user ? $user['type'] : null;
$user_name = $user ? ($user['prenom'] . ' ' . $user['nom']) : 'Utilisateur';

// Temps de redirection automatique (5 secondes)
$redirect_delay = 5;
$redirect_url = '';

// Déterminer la redirection selon le type d'utilisateur ou page précédente
if ($user) {
    switch ($user['type']) {
        case 'client':
            $redirect_url = '../../views/client/client.php';
            break;
        case 'admin':
            $redirect_url = '../../views/admin_hotel/admin-hotel.php';
            break;
        case 'employe':
            $redirect_url = '../../views/employer/employer.php';
            break;
        case 'super_admin':
            $redirect_url = '../../views/super_admin/super-admin-hotel.php';
            break;
        default:
            $redirect_url = '../../views/inscription/connexion.php';
    }
} else {
    $redirect_url = '../../views/inscription/connexion.php';
}

// Récupérer la page demandée (si disponible)
$requested_page = isset($_SERVER['HTTP_REFERER']) ? basename($_SERVER['HTTP_REFERER']) : 'cette page';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès Refusé - HotelCam</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .access-denied-container {
            max-width: 600px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            background: linear-gradient(135deg, #f56565 0%, #c53030 100%);
            padding: 40px;
            text-align: center;
            color: white;
        }

        .lock-icon {
            font-size: 80px;
            margin-bottom: 20px;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 16px;
            opacity: 0.9;
        }

        .content {
            padding: 40px;
        }

        .error-code {
            text-align: center;
            font-size: 72px;
            font-weight: bold;
            color: #e53e3e;
            margin-bottom: 20px;
            font-family: monospace;
        }

        .message-box {
            background: #fef5e7;
            border-left: 4px solid #ed8936;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 8px;
        }

        .message-box h3 {
            color: #ed8936;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .message-box p {
            color: #744210;
            line-height: 1.6;
        }

        .user-info {
            background: #f7fafc;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }

        .user-info h3 {
            color: #2d3748;
            margin-bottom: 15px;
            font-size: 18px;
            border-bottom: 2px solid #cbd5e0;
            padding-bottom: 10px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #4a5568;
        }

        .info-value {
            color: #2d3748;
        }

        .role-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .role-client {
            background: #4299e1;
            color: white;
        }

        .role-admin {
            background: #ed8936;
            color: white;
        }

        .role-employe {
            background: #48bb78;
            color: white;
        }

        .role-super_admin {
            background: #8b5cf6;
            color: white;
        }

        .role-unknown {
            background: #a0aec0;
            color: white;
        }

        .actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            text-align: center;
        }

        .btn-primary {
            background: #4299e1;
            color: white;
        }

        .btn-primary:hover {
            background: #3182ce;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(66, 153, 225, 0.3);
        }

        .btn-secondary {
            background: #48bb78;
            color: white;
        }

        .btn-secondary:hover {
            background: #38a169;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #e53e3e;
            color: white;
        }

        .btn-danger:hover {
            background: #c53030;
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #cbd5e0;
            color: #4a5568;
        }

        .btn-outline:hover {
            border-color: #4299e1;
            color: #4299e1;
        }

        .redirect-timer {
            text-align: center;
            padding: 15px;
            background: #edf2f7;
            border-radius: 8px;
            color: #4a5568;
            font-size: 14px;
        }

        .redirect-timer span {
            font-weight: bold;
            color: #e53e3e;
            font-size: 18px;
        }

        .suggestions {
            background: #e6fffa;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }

        .suggestions h4 {
            color: #234e52;
            margin-bottom: 10px;
        }

        .suggestions ul {
            margin-left: 20px;
            color: #234e52;
        }

        .suggestions li {
            margin: 8px 0;
        }

        .footer {
            background: #f7fafc;
            padding: 20px;
            text-align: center;
            color: #718096;
            font-size: 12px;
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 640px) {
            .content {
                padding: 20px;
            }
            
            .header {
                padding: 30px;
            }
            
            .actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="access-denied-container">
        <div class="header">
            <div class="lock-icon">
                🔒
            </div>
            <h1>Accès Refusé</h1>
            <p>Vous n'avez pas l'autorisation d'accéder à cette page</p>
        </div>

        <div class="content">
            <div class="error-code">
                403
            </div>

            <div class="message-box">
                <h3>⚠️ Accès non autorisé</h3>
                <p>
                    Vous avez tenté d'accéder à <strong><?php echo htmlspecialchars($requested_page); ?></strong>, 
                    mais votre compte ne dispose pas des privilèges nécessaires pour consulter cette page.
                </p>
            </div>

            <?php if ($user): ?>
                <div class="user-info">
                    <h3>
                        📋 Informations de votre compte
                        <span class="role-badge role-<?php echo $user_type; ?>">
                            <?php 
                            switch($user_type) {
                                case 'client':
                                    echo 'Client';
                                    break;
                                case 'admin':
                                    echo 'Administrateur Hôtel';
                                    break;
                                case 'employe':
                                    echo 'Employé';
                                    break;
                                case 'super_admin':
                                    echo 'Super Administrateur';
                                    break;
                                default:
                                    echo 'Type inconnu';
                            }
                            ?>
                        </span>
                    </h3>
                    <div class="info-row">
                        <span class="info-label">Nom complet :</span>
                        <span class="info-value"><?php echo htmlspecialchars($user_name); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email :</span>
                        <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Type de compte :</span>
                        <span class="info-value">
                            <?php 
                            if ($user_type === 'admin' || $user_type === 'employe') {
                                echo htmlspecialchars($user_type . ' - ' . ($user['nom_hotel'] ?? 'Hôtel non spécifié'));
                            } elseif ($user_type === 'super_admin') {
                                echo 'Super Administrateur';
                            } else {
                                echo htmlspecialchars($user_type);
                            }
                            ?>
                        </span>
                    </div>
                    <?php if ($user_type === 'employe' && isset($user['fonction'])): ?>
                    <div class="info-row">
                        <span class="info-label">Fonction :</span>
                        <span class="info-value"><?php echo htmlspecialchars($user['fonction']); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="info-row">
                        <span class="info-label">Connecté depuis :</span>
                        <span class="info-value"><?php echo date('d/m/Y H:i', $user['login_time']); ?></span>
                    </div>
                </div>
            <?php else: ?>
                <div class="message-box" style="background: #fef5e7;">
                    <h3>🔐 Session non trouvée</h3>
                    <p>
                        Vous n'êtes pas connecté ou votre session a expiré. 
                        Veuillez vous connecter pour accéder à cette page.
                    </p>
                </div>
            <?php endif; ?>

            <div class="suggestions">
                <h4>💡 Suggestions :</h4>
                <ul>
                    <?php if ($user): ?>
                        <li>Vérifiez que vous utilisez le bon compte pour accéder à cette section</li>
                        <li>Contactez l'administrateur si vous pensez avoir besoin d'accès à cette page</li>
                        <li>Retournez à votre tableau de bord pour accéder aux fonctionnalités autorisées</li>
                    <?php else: ?>
                        <li>Connectez-vous avec vos identifiants</li>
                        <li>Vérifiez que vous avez bien activé votre compte</li>
                        <li>Contactez le support si vous n'arrivez pas à vous connecter</li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="actions">
                <?php if ($user): ?>
                    <a href="<?php echo $redirect_url; ?>" class="btn btn-primary">
                        🏠 Retour à mon tableau de bord
                    </a>
                    <a href="../../controlleurs/connexioncontrollers/LoginController.php?action=logout" class="btn btn-danger">
                        🚪 Se déconnecter
                    </a>
                <?php else: ?>
                    <a href="connexion.php" class="btn btn-primary">
                        🔑 Se connecter
                    </a>
                    <a href="inscription/inscription-client-new.php" class="btn btn-secondary">
                        📝 Créer un compte
                    </a>
                <?php endif; ?>
                <a href="javascript:history.back()" class="btn btn-outline">
                    ◀ Retour à la page précédente
                </a>
            </div>

            <div class="redirect-timer">
                Redirection automatique vers 
                <?php if ($user): ?>
                    votre tableau de bord
                <?php else: ?>
                    la page de connexion
                <?php endif; ?> 
                dans <span id="countdown"><?php echo $redirect_delay; ?></span> secondes...
            </div>
        </div>

        <div class="footer">
            <p>© <?php echo date('Y'); ?> HotelCam - Tous droits réservés</p>
            <p>Besoin d'aide ? Contactez le support à <a href="mailto:support@hotelcam.com">support@hotelcam.com</a></p>
        </div>
    </div>

    <script>
        // Compte à rebours pour redirection automatique
        let seconds = <?php echo $redirect_delay; ?>;
        const countdownElement = document.getElementById('countdown');
        const redirectUrl = '<?php echo $redirect_url; ?>';
        
        const timer = setInterval(function() {
            seconds--;
            if (countdownElement) {
                countdownElement.textContent = seconds;
            }
            
            if (seconds <= 0) {
                clearInterval(timer);
                window.location.href = redirectUrl;
            }
        }, 1000);

        // Animation supplémentaire pour rendre la page plus interactive
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.access-denied-container');
            if (container) {
                container.style.animation = 'slideIn 0.5s ease-out';
            }
        });
    </script>
</body>
</html>