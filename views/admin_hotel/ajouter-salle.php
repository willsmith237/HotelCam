<?php
// views/admin_hotel/ajouter-salle.php
require_once '../../config/check_session.php';
// Permettre à la fois admin et employé
if ($_SESSION['user']['type'] !== 'admin' && $_SESSION['user']['type'] !== 'employe') {
    header('Location: ../inscription/connexion.php?error=1&msg=Accès non autorisé');
    exit;
}

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une salle - HotelCam</title>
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
<body class="bg-dark">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?php echo htmlspecialchars($_GET['msg'] ?? 'Erreur lors de l\'ajout'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card card-custom">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">
                            <i class="bi bi-easel-fill me-2"></i>
                            Ajouter une salle
                        </h4>
                        <small>Hôtel: <strong><?php echo htmlspecialchars($user['nom_hotel'] ?? 'Non défini'); ?></strong></small>
                    </div>
                    <div class="card-body">
                        <form action="../../controlleurs/reservationcontrollers/EspaceControllers.php?action=createsalle" 
                              method="POST" 
                              enctype="multipart/form-data">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">
                                        <i class="bi bi-hash"></i> Numéro de salle <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="numero" class="form-control" placeholder="Ex: Salle A, Salle 101" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">
                                        <i class="bi bi-cash-stack"></i> Prix par jour (FCFA) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="prix" class="form-control" placeholder="Ex: 50000" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">
                                        <i class="bi bi-building"></i> Type de salle <span class="text-danger">*</span>
                                    </label>
                                    <select name="type_salle" class="form-select" required>
                                        <option value="">Sélectionner un type</option>
                                        <option value="réunion">Salle de réunion</option>
                                        <option value="conférence">Salle de conférence</option>
                                        <option value="banquet">Salle de banquet</option>
                                        <option value="séminaire">Salle de séminaire</option>
                                        <option value="formation">Salle de formation</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-white">
                                        <i class="bi bi-tag"></i> Catégorie <span class="text-danger">*</span>
                                    </label>
                                    <select name="categorie" class="form-select" required>
                                        <option value="">Sélectionner une catégorie</option>
                                        <option value="petite">Petite (1-20 pers)</option>
                                        <option value="moyenne">Moyenne (21-50 pers)</option>
                                        <option value="grande">Grande (51-100 pers)</option>
                                        <option value="prestige">Prestige (100+ pers)</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label text-white">
                                        <i class="bi bi-image"></i> Image de la salle
                                    </label>
                                    <input type="file" name="images" class="form-control" accept="image/png,image/jpeg,image/jpg,image/webp">
                                    <small class="text-secondary">Formats acceptés: PNG, JPEG, JPG, WEBP</small>
                                </div>
                            </div>
                            
                            <div class="alert alert-info mt-3">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                Un espace sera automatiquement créé avec le statut <strong>"disponible"</strong>
                            </div>
                            
                            <div class="d-flex justify-content-end gap-3 mt-4">
                                <a href="admin-hotel.php?page=liste-salle.php" class="btn btn-secondary">
                                    <i class="bi bi-x-circle me-2"></i> Annuler
                                </a>
                                <button type="submit" name="action" value="createsalle" class="btn btn-warning-custom">
                                    <i class="bi bi-save me-2"></i> Ajouter la salle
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