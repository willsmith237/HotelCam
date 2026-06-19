<?php
// views/admin_hotel/AdminParametres.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../controlleurs/package.php';

// Vérifier que l'utilisateur est admin
if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'admin') {
    header('Location: ../inscription/connexion.php?error=1&msg=Accès non autorisé');
    exit;
}

$adminModel = new AdminHotelModels();
$hotelModel = new HotelModels();

$id_admin = $_SESSION['user']['id'];
$id_hotel = $_SESSION['user']['id_hotel'];

// Récupérer les informations de l'admin
$admin = $adminModel->find($id_admin);

// Récupérer les informations de l'hôtel
$hotel = $hotelModel->find($id_hotel);

$error = '';
$success = '';
$successHotel = '';

// Traitement du formulaire de modification de l'admin
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ========== MODIFICATION DES INFOS ADMIN ==========
    if (isset($_POST['action']) && $_POST['action'] == 'update_admin') {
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
            // Vérifier si l'email existe déjà pour un autre admin
            $existingAdmin = $adminModel->findByEmail($email);
            if ($existingAdmin && $existingAdmin->id_admin != $id_admin) {
                $error = 'Cet email est déjà utilisé par un autre administrateur';
            } else {
                $mot_passe_hash = null;
                if (!empty($mot_passe)) {
                    $mot_passe_hash = password_hash($mot_passe, PASSWORD_DEFAULT);
                }
                
                $result = $adminModel->updateAdmin($id_admin, $nom, $prenom, $email, $telephone, $mot_passe_hash);
                
                if ($result) {
                    $_SESSION['user']['nom'] = $nom;
                    $_SESSION['user']['prenom'] = $prenom;
                    $_SESSION['user']['email'] = $email;
                    $_SESSION['user']['telephone'] = $telephone;
                    
                    $success = 'Vos informations ont été mises à jour avec succès';
                    $admin = $adminModel->find($id_admin);
                } else {
                    $error = 'Erreur lors de la mise à jour';
                }
            }
        }
    }
    
    // ========== MODIFICATION DES INFOS HOTEL ==========
    if (isset($_POST['action']) && $_POST['action'] == 'update_hotel') {
        $nom_hotel = trim($_POST['nom_hotel']);
        $nombre_etoile = trim($_POST['nombre_etoile']);
        $descriptions = trim($_POST['descriptions']);
        $nombre_chambre = intval($_POST['nombre_chambre']);
        
        // Validation
        if (empty($nom_hotel) || empty($nombre_etoile) || empty($nombre_chambre)) {
            $error = 'Tous les champs sont obligatoires';
        } else {
            // Gestion de l'upload du document
            $documents = $hotel->documents;
            if (!empty($_FILES['documents']['name'])) {
                $extensions = ['png', 'jpeg', 'jpg', 'webp', 'pdf'];
                $fileName = explode('.', $_FILES['documents']['name']);
                $extension = strtolower(end($fileName));
                
                if (in_array($extension, $extensions)) {
                    $uploadDir = '../../assets/document/';
                    if (!file_exists($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    $documents = 'Hotel_' . $id_hotel . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $nom_hotel) . '.' . $extension;
                    move_uploaded_file($_FILES['documents']['tmp_name'], $uploadDir . $documents);
                }
            }
            
            $result = $hotelModel->updateHotel($id_hotel, $nom_hotel, $nombre_etoile, $descriptions, $nombre_chambre, $documents);
            
            if ($result) {
                $successHotel = 'Les informations de l\'hôtel ont été mises à jour avec succès';
                $hotel = $hotelModel->find($id_hotel);
                $_SESSION['user']['nom_hotel'] = $nom_hotel;
            } else {
                $error = 'Erreur lors de la mise à jour de l\'hôtel';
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
    <title>Paramètres - HotelCam</title>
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
            max-width: 1200px;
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
            padding: 10px 25px;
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

        .section-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #eee;
        }

        .section-title {
            color: #ff9800;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ff9800;
            display: inline-block;
        }

        .info-readonly {
            background: #e9ecef;
            padding: 8px 12px;
            border-radius: 8px;
            color: #495057;
        }

        .document-link {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">
            <i class="bi bi-gear-fill text-warning me-2"></i>
            Paramètres du compte
        </h2>
        <a href="admin-hotel.php" class="btn-back">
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

    <?php if ($successHotel): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php echo htmlspecialchars($successHotel); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- SECTION HÔTEL -->
        <div class="col-md-6">
            <div class="section-card">
                <h4 class="section-title">
                    <i class="bi bi-building text-warning me-2"></i>
                    Informations de l'hôtel
                </h4>
                
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_hotel">
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-tag"></i> Nom de l'hôtel <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="nom_hotel" class="form-control" 
                               value="<?php echo htmlspecialchars($hotel->nom_hotel ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-star-fill"></i> Nombre d'étoiles <span class="text-danger">*</span>
                        </label>
                        <select name="nombre_etoile" class="form-select" required>
                            <option value="">Sélectionner</option>
                            <option value="1" <?php echo ($hotel->nombre_etoile == '1') ? 'selected' : ''; ?>>⭐ 1 étoile</option>
                            <option value="2" <?php echo ($hotel->nombre_etoile == '2') ? 'selected' : ''; ?>>⭐⭐ 2 étoiles</option>
                            <option value="3" <?php echo ($hotel->nombre_etoile == '3') ? 'selected' : ''; ?>>⭐⭐⭐ 3 étoiles</option>
                            <option value="4" <?php echo ($hotel->nombre_etoile == '4') ? 'selected' : ''; ?>>⭐⭐⭐⭐ 4 étoiles</option>
                            <option value="5" <?php echo ($hotel->nombre_etoile == '5') ? 'selected' : ''; ?>>⭐⭐⭐⭐⭐ 5 étoiles</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-chat-text"></i> Description
                        </label>
                        <textarea name="descriptions" class="form-control" rows="4" 
                                  placeholder="Description de l'hôtel..."><?php echo htmlspecialchars($hotel->descriptions ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-door-open"></i> Nombre de chambres <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="nombre_chambre" class="form-control" 
                               value="<?php echo htmlspecialchars($hotel->nombre_chambre ?? 0); ?>" min="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-file-pdf"></i> Document / Logo
                        </label>
                        <input type="file" name="documents" class="form-control" accept="image/png,image/jpeg,image/jpg,image/webp,application/pdf">
                        <small class="text-secondary">Formats acceptés: PNG, JPEG, JPG, WEBP, PDF</small>
                        <?php if (!empty($hotel->documents)): ?>
                            <div class="document-link mt-2">
                                <i class="bi bi-file-earmark-text"></i>
                                <a href="../../assets/document/<?php echo $hotel->documents; ?>" target="_blank" class="text-primary">
                                    Voir le document actuel
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle"></i> 
                        La région, la ville et l'ID de l'hôtel ne peuvent pas être modifiés.
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn-submit">
                            <i class="bi bi-save"></i> Enregistrer l'hôtel
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- SECTION ADMIN -->
        <div class="col-md-6">
            <div class="section-card">
                <h4 class="section-title">
                    <i class="bi bi-person-circle text-warning me-2"></i>
                    Mes informations
                </h4>
                
                <form action="" method="POST">
                    <input type="hidden" name="action" value="update_admin">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="bi bi-person"></i> Nom <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nom" class="form-control" 
                                   value="<?php echo htmlspecialchars($admin->nom ?? ''); ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                <i class="bi bi-person"></i> Prénom <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="prenom" class="form-control" 
                                   value="<?php echo htmlspecialchars($admin->prenom ?? ''); ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-envelope"></i> Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" name="email" class="form-control" 
                               value="<?php echo htmlspecialchars($admin->email ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-telephone"></i> Téléphone <span class="text-danger">*</span>
                        </label>
                        <input type="tel" name="telephone" class="form-control" 
                               value="<?php echo htmlspecialchars($admin->telephone ?? ''); ?>" required>
                    </div>
                    
                    <!-- Informations non modifiables -->
                    <div class="alert alert-secondary small">
                        <i class="bi bi-info-circle"></i>
                        <strong>Informations non modifiables :</strong><br>
                        - ID Administrateur : <?php echo $admin->id_admin ?? 'N/A'; ?><br>
                        - ID Hôtel : <?php echo $hotel->id_hotel ?? 'N/A'; ?><br>
                        - Région : <?php echo htmlspecialchars($hotel->region ?? 'Non définie'); ?><br>
                        - Ville : <?php echo htmlspecialchars($hotel->ville ?? 'Non définie'); ?>
                    </div>
                    
                    <div class="separator" style="border-top: 1px solid #eee; margin: 15px 0;"></div>
                    
                    <h6 class="mb-3">
                        <i class="bi bi-lock text-warning"></i> Changer le mot de passe
                    </h6>
                    <p class="text-secondary small mb-3">Laissez vide si vous ne souhaitez pas modifier votre mot de passe</p>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nouveau mot de passe</label>
                            <div class="input-group">
                                <input type="password" name="mot_passe" id="mot_passe" class="form-control" 
                                       placeholder="Minimum 6 caractères">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirmer le mot de passe</label>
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
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn-submit">
                            <i class="bi bi-save"></i> Enregistrer mes informations
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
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