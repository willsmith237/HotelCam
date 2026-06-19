<?php
// views/employer/modifier-table.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';
requireUserType('employe');

$user = getCurrentUser();
$id_table = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_table === 0) {
    header('location:liste-tables.php?error=1&msg=ID de table invalide');
    exit;
}

$tableModel = new TableRestaurantModels();
$table = $tableModel->findTableWithEspaceStatus($id_table);

if (!$table) {
    header('location:liste-tables.php?error=1&msg=Table non trouvée');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero_table = trim($_POST['numero_table']);
    $capacite = trim($_POST['capacite']);
    $statut_espace = trim($_POST['statut_espace']);
    
    if (empty($numero_table)) {
        $error = 'Le numéro de table est obligatoire';
    } else {
        $result = $tableModel->update(
            $id_table,
            $numero_table,
            $table->images,
            $table->id_espace
        );
        
        if ($result !== false) {
            $espaceModel = new EspaceModels();
            $espaceModel->updateStatut($table->id_espace, $statut_espace);
            
            $success = 'Table modifiée avec succès';
            $table = $tableModel->findTableWithEspaceStatus($id_table);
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
    <title>Modifier la table - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <style>
        body { background: #0d0d0d; }
        .card-custom { background: #1a1a1a; border: 1px solid #2d2d2d; }
        .form-control, .form-select { background: #2d2d2d; border: 1px solid #3d3d3d; color: white; }
        .form-control:focus, .form-select:focus { border-color: #ff9800; box-shadow: 0 0 0 0.2rem rgba(255,152,0,0.25); }
        .btn-warning-custom { background: #ff9800; color: black; font-weight: 600; }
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
                            Modifier la table
                        </h4>
                        <small>Hôtel: <strong><?php echo htmlspecialchars($user['nom_hotel']); ?></strong></small>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">Numéro de table *</label>
                                    <input type="text" name="numero_table" class="form-control" 
                                           value="<?php echo htmlspecialchars($table->numero_table); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">Capacité</label>
                                    <input type="number" name="capacite" class="form-control" 
                                           value="<?php echo htmlspecialchars($table->capacite ?? ''); ?>" placeholder="Nombre de personnes">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label text-white">Statut de l'espace</label>
                                    <select name="statut_espace" class="form-select">
                                        <option value="disponible" <?php echo $table->espace_statut == 'disponible' ? 'selected' : ''; ?>>Disponible</option>
                                        <option value="occupe" <?php echo $table->espace_statut == 'occupe' ? 'selected' : ''; ?>>Occupé</option>
                                        <option value="maintenance" <?php echo $table->espace_statut == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="alert alert-info mt-3">
                                ID Table: <strong><?php echo $table->id_table; ?></strong> | 
                                ID Espace: <strong><?php echo $table->id_espace; ?></strong>
                            </div>
                            
                            <div class="d-flex justify-content-end gap-3 mt-4">
                                <a href="liste-tables.php" class="btn btn-secondary">Annuler</a>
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