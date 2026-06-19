<?php
// views/admin_hotel/add-employer.php
require_once '../../config/check_session.php';
requireUserType('admin');

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un employé - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            margin-top: 30px;
            max-width: 800px;
        }

        .page-title {
            color: #ff9800;
            font-weight: 600;
            margin-bottom: 25px;
            border-left: 4px solid #ff9800;
            padding-left: 15px;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            border-radius: 8px;
            padding: 8px 20px;
            transition: 0.3s;
            text-decoration: none;
        }
        .btn-back:hover {
            background: #5a6268;
            color: white;
        }

        .btn-submit {
            background: #ff9800;
            color: black;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 8px;
            border: none;
            transition: 0.3s;
        }
        .btn-submit:hover {
            background: #e68900;
            transform: translateY(-2px);
        }

        .form-label {
            font-weight: 500;
            color: #333;
        }

        .form-control, .form-select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 15px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #ff9800;
            box-shadow: 0 0 0 0.2rem rgba(255,152,0,0.25);
        }

        .info-card {
            background: #fff3cd;
            border-left: 4px solid #ff9800;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">
            <i class="bi bi-person-plus-fill text-warning me-2"></i>
            Ajouter un employé
        </h2>
        <a href="admin-hotel.php?page=liste-employers.php" class="btn-back">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <!-- Message d'information -->
    <div class="info-card">
        <i class="bi bi-building text-warning me-2"></i>
        <strong>Hôtel :</strong> <?php echo htmlspecialchars($user['nom_hotel']); ?>
        <br>
        <small class="text-secondary">L'employé sera automatiquement affecté à votre hôtel.</small>
    </div>

    <!-- Affichage des messages de succès ou d'erreur -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php echo htmlspecialchars($_GET['msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php echo htmlspecialchars($_GET['msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    
    <!-- Dans add-employer.php, vérifiez cette ligne -->
    <form action="../../controlleurs/employercontrollers/EmployerControllers.php?action=create" method="POST">
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-person"></i> Nom <span class="text-danger">*</span>
                </label>
                <input type="text" name="nom" class="form-control" 
                       placeholder="Nom de l'employé" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-person"></i> Prénom <span class="text-danger">*</span>
                </label>
                <input type="text" name="prenom" class="form-control" 
                       placeholder="Prénom de l'employé" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-envelope"></i> Email <span class="text-danger">*</span>
                </label>
                <input type="email" name="email" class="form-control" 
                       placeholder="exemple@email.com" required>
                <small class="text-secondary">L'email servira d'identifiant pour la connexion</small>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-telephone"></i> Téléphone <span class="text-danger">*</span>
                </label>
                <input type="tel" name="telephone" class="form-control" 
                       placeholder="6XXXXXXXX" required>
                <small class="text-secondary">9 à 15 chiffres</small>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-briefcase"></i> Fonction <span class="text-danger">*</span>
                </label>
                <select name="fonction" class="form-select" required>
                    <option value="">Sélectionner une fonction</option>
                    <option value="réceptionniste">🏨 Réceptionniste</option>
                    <option value="femme de ménage">🧹 Femme de ménage</option>
                    <option value="serveur">🍽️ Serveur / Serveuse</option>
                    <option value="cuisinier">👨‍🍳 Cuisinier</option>
                    <option value="gérant">📋 Gérant</option>
                    <option value="maintenance">🔧 Maintenance</option>
                    <option value="comptable">💰 Comptable</option>
                    <option value="marketing">📢 Marketing</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-lock"></i> Mot de passe <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                    <input type="password" name="mot_passe" id="mot_passe" 
                           class="form-control" 
                           placeholder="Minimum 6 caractères" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <small class="text-secondary">Minimum 6 caractères</small>
            </div>
        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-3">
            <a href="admin-hotel.php?page=liste-employers.php" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Annuler
            </a>
            <button type="submit" class="btn btn-warning" name="action" value="create">
                <i class="bi bi-save"></i> Ajouter l'employé
            </button>
        </div>
    </form>
</div>

<script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('mot_passe');
    
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('bi-eye');
            this.querySelector('i').classList.toggle('bi-eye-slash');
        });
    }
</script>

</body>
</html>