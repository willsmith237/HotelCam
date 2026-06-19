<?php
// controlleurs/client/ClientParametresControllers.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../controlleurs/package.php';

// Vérifier que l'utilisateur est client
if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'client') {
    header('Location: ../inscription/connexion.php?error=1&msg=Accès non autorisé');
    exit;
}

$clientModel = new ClientModels();
$id_client = $_SESSION['user']['id'];

// Récupérer les informations du client
$client = $clientModel->find($id_client);

$error = '';
$success = '';

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $mot_passe = isset($_POST['mot_passe']) ? $_POST['mot_passe'] : '';
    $confirmer_mot_passe = isset($_POST['confirmer_mot_passe']) ? $_POST['confirmer_mot_passe'] : '';
    
    // Validation des champs
    if (empty($nom) || empty($prenom) || empty($email) || empty($telephone)) {
        $error = 'Tous les champs sont obligatoires';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format d\'email invalide';
    } elseif (!preg_match('/^[0-9]{9,15}$/', $telephone)) {
        $error = 'Numéro de téléphone invalide (9 à 15 chiffres)';
    } elseif (!empty($mot_passe) && strlen($mot_passe) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères';
    } elseif (!empty($mot_passe) && $mot_passe !== $confirmer_mot_passe) {
        $error = 'Les mots de passe ne correspondent pas';
    } else {
        // Vérifier si l'email existe déjà pour un autre client
        $existingClient = $clientModel->findByEmail($email);
        if ($existingClient && $existingClient->id_client != $id_client) {
            $error = 'Cet email est déjà utilisé par un autre compte';
        } else {
            // Préparer les données pour la mise à jour
            $mot_passe_hash = null;
            if (!empty($mot_passe)) {
                $mot_passe_hash = password_hash($mot_passe, PASSWORD_DEFAULT);
            }
            
            // Mettre à jour le client
            $result = $clientModel->updateClient($id_client, $nom, $prenom, $email, $telephone, $mot_passe_hash);
            
            if ($result) {
                // Mettre à jour la session
                $_SESSION['user']['nom'] = $nom;
                $_SESSION['user']['prenom'] = $prenom;
                $_SESSION['user']['email'] = $email;
                $_SESSION['user']['telephone'] = $telephone;
                
                $success = 'Vos informations ont été mises à jour avec succès';
                
                // Recharger les données
                $client = $clientModel->find($id_client);
            } else {
                $error = 'Erreur lors de la mise à jour';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes paramètres - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <style>
        body {
            background-color: #f4f6f9;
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

        .form-control {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 15px;
        }
        .form-control:focus {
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

        .separator {
            border-top: 1px solid #eee;
            margin: 25px 0;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">
            <i class="bi bi-gear-fill text-warning me-2"></i>
            Mes paramètres
        </h2>
        <a href="client.php?page=container.php" class="btn-back">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <!-- Affichage des messages -->
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Informations du client -->
    <div class="info-card">
        <i class="bi bi-person-circle text-warning me-2"></i>
        <strong>Mon compte</strong>
        <br>
        <small class="text-secondary">Vous pouvez modifier vos informations personnelles ci-dessous.</small>
    </div>

    <!-- Formulaire de modification -->
    <form action="" method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-person"></i> Nom <span class="text-danger">*</span>
                </label>
                <input type="text" name="nom" class="form-control" 
                       value="<?php echo htmlspecialchars($client->nom ?? ''); ?>" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-person"></i> Prénom <span class="text-danger">*</span>
                </label>
                <input type="text" name="prenom" class="form-control" 
                       value="<?php echo htmlspecialchars($client->prenom ?? ''); ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-envelope"></i> Email <span class="text-danger">*</span>
                </label>
                <input type="email" name="email" class="form-control" 
                       value="<?php echo htmlspecialchars($client->email ?? ''); ?>" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-telephone"></i> Téléphone <span class="text-danger">*</span>
                </label>
                <input type="tel" name="telephone" class="form-control" 
                       value="<?php echo htmlspecialchars($client->telephone ?? ''); ?>" required>
            </div>
        </div>

        <!-- Informations non modifiables -->
        <div class="alert alert-secondary small">
            <i class="bi bi-info-circle"></i>
            <strong>Informations non modifiables :</strong><br>
            - ID Client : <?php echo $client->id_client ?? 'N/A'; ?><br>
            - Date d'inscription : <?php echo date('d/m/Y', strtotime($client->date_inscription ?? date('Y-m-d'))); ?>
        </div>

        <div class="separator"></div>

        <!-- Section modification du mot de passe -->
        <h5 class="mb-3">
            <i class="bi bi-lock text-warning me-2"></i>
            Changer le mot de passe
        </h5>
        <p class="text-secondary small mb-3">Laissez vide si vous ne souhaitez pas modifier votre mot de passe</p>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-key"></i> Nouveau mot de passe
                </label>
                <div class="input-group">
                    <input type="password" name="mot_passe" id="mot_passe" class="form-control" 
                           placeholder="Minimum 6 caractères">
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    <i class="bi bi-key"></i> Confirmer le mot de passe
                </label>
                <div class="input-group">
                    <input type="password" name="confirmer_mot_passe" id="confirmer_mot_passe" class="form-control" 
                           placeholder="Retapez le nouveau mot de passe">
                    <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="passwordMatchMessage" class="small mt-1 mb-3"></div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-3">
            <a href="accueil-client.php" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Annuler
            </a>
            <button type="submit" class="btn-submit">
                <i class="bi bi-save"></i> Enregistrer les modifications
            </button>
        </div>
    </form>
</div>

<script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle password visibility for new password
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
    
    // Toggle password visibility for confirm password
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const confirmPasswordInput = document.getElementById('confirmer_mot_passe');
    
    if (toggleConfirmPassword && confirmPasswordInput) {
        toggleConfirmPassword.addEventListener('click', function() {
            const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPasswordInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('bi-eye');
            this.querySelector('i').classList.toggle('bi-eye-slash');
        });
    }
    
    // Vérifier si les mots de passe correspondent
    const motPasse = document.getElementById('mot_passe');
    const confirmerMotPasse = document.getElementById('confirmer_mot_passe');
    const messageDiv = document.getElementById('passwordMatchMessage');
    
    function checkPasswordMatch() {
        if (motPasse.value === '' && confirmerMotPasse.value === '') {
            messageDiv.innerHTML = '';
            messageDiv.className = '';
            return;
        }
        
        if (motPasse.value === confirmerMotPasse.value) {
            messageDiv.innerHTML = '<i class="bi bi-check-circle-fill text-success"></i> Les mots de passe correspondent';
            messageDiv.className = 'text-success';
        } else {
            messageDiv.innerHTML = '<i class="bi bi-exclamation-triangle-fill text-danger"></i> Les mots de passe ne correspondent pas';
            messageDiv.className = 'text-danger';
        }
    }
    
    if (motPasse && confirmerMotPasse) {
        motPasse.addEventListener('keyup', checkPasswordMatch);
        confirmerMotPasse.addEventListener('keyup', checkPasswordMatch);
    }
</script>

</body>
</html>