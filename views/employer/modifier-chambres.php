<?php
// views/employer/modifier-chambre.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';

ob_start();
requireUserType('employe');

$user = getCurrentUser();
$id_hotel = $user['id_hotel'];
$id_chambre = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_chambre === 0) {
    header('location:liste-chambres.php?error=1&msg=ID de chambre invalide');
    exit;
}

$chambreModel = new ChambreModels();
$chambre = $chambreModel->findChambreWithEspaceStatus($id_chambre);

if (!$chambre) {
    header('location:liste-chambres.php?error=1&msg=Chambre non trouvée');
    exit;
}

// Traitement du formulaire de modification
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = trim($_POST['numero']);
    $prix = trim($_POST['prix']);
    $type_chambre = trim($_POST['type_chambre']);
    $statut_espace = trim($_POST['statut_espace']);
    
    if (empty($numero) || empty($prix) || empty($type_chambre)) {
        $error = 'Tous les champs sont obligatoires';
    } else {
        // Mettre à jour la chambre
        $result = $chambreModel->update(
            $id_chambre,
            $numero,
            $prix,
            $chambre->statuts,
            $type_chambre,
            $chambre->images,
            $chambre->id_espace
        );
        
        if ($result !== false) {
            // Mettre à jour le statut de l'espace
            $espaceModel = new EspaceModels();
            $espaceModel->updateStatut($chambre->id_espace, $statut_espace);
            
            $success = 'Chambre modifiée avec succès';

            // Recharger les données
            $chambre = $chambreModel->findChambreWithEspaceStatus($id_chambre);
            // header('location: liste-chambres.php');

        } else {
            $error = 'Erreur lors de la modification';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la chambre - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <style>
        body { background: #0d0d0d; }
        .card-custom { background: #1a1a1a; border: 1px solid #2d2d2d; }
        .form-control, .form-select { background: #2d2d2d; border: 1px solid #3d3d3d; color: white; }
        .form-control:focus, .form-select:focus { border-color: #ff9800; box-shadow: 0 0 0 0.2rem rgba(255,152,0,0.25); }
        .btn-warning-custom { background: #ff9800; color: black; font-weight: 600; }
        .btn-warning-custom:hover { background: #e68900; }
        .btn-back-custom {
            background: #6c757d;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-back-custom:hover {
            background: #5a6268;
            color: white;
            transform: translateY(-2px);
        }
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <!-- BOUTON DE RETOUR EN HAUT DU FORMULAIRE -->
                <!-- BOUTON DE RETOUR TOTALEMENT À GAUCHE -->
                <div class="text-end mb-3">
                    <a href="employer.php?page=liste-chambres.php" class="btn-back-custom">
                        <i class="bi bi-arrow-left me-2"></i> Retour à la liste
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

                <div class="card card-custom">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">
                            <i class="bi bi-pencil-square me-2"></i>
                            Modifier la chambre
                        </h4>
                        <small>Hôtel: <strong><?php echo htmlspecialchars($user['nom_hotel']); ?></strong></small>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">
                                        <i class="bi bi-hash"></i> Numéro de chambre <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="numero" class="form-control" 
                                           value="<?php echo htmlspecialchars($chambre->numero); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">
                                        <i class="bi bi-cash-stack"></i> Prix par nuit (FCFA) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="prix" class="form-control" 
                                           value="<?php echo htmlspecialchars($chambre->prix); ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">
                                        <i class="bi bi-building"></i> Type de chambre <span class="text-danger">*</span>
                                    </label>
                                    <select name="type_chambre" class="form-select" required>
                                        <option value="simple" <?php echo $chambre->type_chambre == 'simple' ? 'selected' : ''; ?>>Simple</option>
                                        <option value="double" <?php echo $chambre->type_chambre == 'double' ? 'selected' : ''; ?>>Double</option>
                                        <option value="twin" <?php echo $chambre->type_chambre == 'twin' ? 'selected' : ''; ?>>Twin</option>
                                        <option value="suite" <?php echo $chambre->type_chambre == 'suite' ? 'selected' : ''; ?>>Suite</option>
                                        <option value="familiale" <?php echo $chambre->type_chambre == 'familiale' ? 'selected' : ''; ?>>Familiale</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">
                                        <i class="bi bi-door-open"></i> Statut de l'espace
                                    </label>
                                    <select name="statut_espace" class="form-select">
                                        <option value="disponible" <?php echo $chambre->espace_statut == 'disponible' ? 'selected' : ''; ?>>
                                            Disponible
                                        </option>
                                        <option value="occupe" <?php echo $chambre->espace_statut == 'occupe' ? 'selected' : ''; ?>>
                                            Occupé
                                        </option>
                                        <option value="maintenance" <?php echo $chambre->espace_statut == 'maintenance' ? 'selected' : ''; ?>>
                                            Maintenance
                                        </option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="alert alert-info mt-3">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                ID Chambre: <strong><?php echo $chambre->id_chambre; ?></strong> 
                            </div>
                            
                            <div class="d-flex justify-content-end gap-3 mt-4">
                                <a href="employer.php?page=liste-chambres.php" class="btn btn-secondary">
                                    <i class="bi bi-x-circle me-2"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-warning-custom">
                                    <i class="bi bi-save me-2"></i> Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
</body>
</html>