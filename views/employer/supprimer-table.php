<?php
// views/employer/supprimer-table.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';
requireUserType('employe');

$id_table = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_table === 0) {
    header('location:liste-table.php?error=1&msg=ID de table invalide');
    exit;
}

$tableModel = new TableRestaurantModels();
$table = $tableModel->find($id_table);

if (!$table) {
    header('location:liste-table.php?error=1&msg=Table non trouvée');
    exit;
}

$result = $tableModel->delete($id_table);

if ($result !== false) {
    header('location:liste-table.php?success=1&msg=Table supprimée avec succès');
    exit;
} else {
    header('location:liste-table.php?error=1&msg=Erreur lors de la suppression');
    exit;
}
?>