<?php
// views/employer/modifier-salle.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';
requireUserType('employe');

$user = getCurrentUser();
$id_hotel = $user['id_hotel'];
$id_salle = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_salle === 0) {
    header('location:liste-salles.php?error=1&msg=ID de salle invalide');
    exit;
}

$salleModel = new SalleModels();
$salle = $salleModel->findSalleWithEspaceStatus($id_salle);

if (!$salle) {
    header('location:liste-salle.php?error=1&msg=Salle non trouvée');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = trim($_POST['numero']);
    $prix = trim($_POST['prix']);
    $type_salle = trim($_POST['type_salle']);
    $categorie = trim($_POST['categorie']);
    $statut_espace = trim($_POST['statut_espace']);
    
    if (empty($numero) || empty($prix) || empty($type_salle) || empty($categorie)) {
        $error = 'Tous les champs sont obligatoires';
    } else {
        $result = $salleModel->update(
            $id_salle,
            $numero,
            $prix,
            $salle->statuts,
            $type_salle,
            $categorie,
            $salle->images,
            $salle->id_espace
        );
        
        if ($result !== false) {
            $espaceModel = new EspaceModels();
            $espaceModel->updateStatut($salle->id_espace, $statut_espace);
            
            $success = 'Salle modifiée avec succès';
            $salle = $salleModel->findSalleWithEspaceStatus($id_salle);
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
    <title>Modifier la salle - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <style>
        body { background: #0d0d0d; }
        .card-custom { background: #1a1a1a; border: 1px solid #2d2d2d; }
        .form-control, .form-select { background: #2d2d2d; border: 1px solid #3d3d3d; color: white; }
        .form-control:focus, .form-select:focus { border-color: #ff9800; box-shadow: 0 0 0 0.2rem rgba(255,152,0,0.25); }
        .btn-warning-custom { background: #ff9800; color: black; font-weight: 600; }
        .btn-warning-custom:hover { background: #e68900; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <div class="card card-custom">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">
                            <i class="bi bi-pencil-square me-2"></i>
                            Modifier la salle
                        </h4>
                        <small>Hôtel: <strong><?php echo htmlspecialchars($user['nom_hotel']); ?></strong></small>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">Numéro de salle *</label>
                                    <input type="text" name="numero" class="form-control" 
                                           value="<?php echo htmlspecialchars($salle->numero); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">Prix par jour (FCFA) *</label>
                                    <input type="number" name="prix" class="form-control" 
                                           value="<?php echo htmlspecialchars($salle->prix); ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">Type de salle *</label>
                                    <select name="type_salle" class="form-select" required>
                                        <option value="réunion" <?php echo $salle->type_salle == 'réunion' ? 'selected' : ''; ?>>Salle de réunion</option>
                                        <option value="conférence" <?php echo $salle->type_salle == 'conférence' ? 'selected' : ''; ?>>Salle de conférence</option>
                                        <option value="banquet" <?php echo $salle->type_salle == 'banquet' ? 'selected' : ''; ?>>Salle de banquet</option>
                                        <option value="séminaire" <?php echo $salle->type_salle == 'séminaire' ? 'selected' : ''; ?>>Salle de séminaire</option>
                                        <option value="formation" <?php echo $salle->type_salle == 'formation' ? 'selected' : ''; ?>>Salle de formation</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">Catégorie *</label>
                                    <select name="categorie" class="form-select" required>
                                        <option value="petite" <?php echo $salle->categorie == 'petite' ? 'selected' : ''; ?>>Petite (1-20 pers)</option>
                                        <option value="moyenne" <?php echo $salle->categorie == 'moyenne' ? 'selected' : ''; ?>>Moyenne (21-50 pers)</option>
                                        <option value="grande" <?php echo $salle->categorie == 'grande' ? 'selected' : ''; ?>>Grande (51-100 pers)</option>
                                        <option value="prestige" <?php echo $salle->categorie == 'prestige' ? 'selected' : ''; ?>>Prestige (100+ pers)</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label text-white">Statut de l'espace</label>
                                    <select name="statut_espace" class="form-select">
                                        <option value="disponible" <?php echo $salle->espace_statut == 'disponible' ? 'selected' : ''; ?>>Disponible</option>
                                        <option value="occupe" <?php echo $salle->espace_statut == 'occupe' ? 'selected' : ''; ?>>Occupé</option>
                                        <option value="maintenance" <?php echo $salle->espace_statut == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="alert alert-info mt-3">
                                ID Salle: <strong><?php echo $salle->id_salle; ?></strong> | 
                                ID Espace: <strong><?php echo $salle->id_espace; ?></strong>
                            </div>
                            
                            <div class="d-flex justify-content-end gap-3 mt-4">
                                <a href="liste-salle.php" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-warning-custom">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>