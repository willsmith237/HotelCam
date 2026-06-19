<?php
// views/employer/supprimer-salle.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';
requireUserType('employe');

$id_salle = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_salle === 0) {
    header('location:liste-salle.php?error=1&msg=ID de salle invalide');
    exit;
}

$salleModel = new SalleModels();
$salle = $salleModel->find($id_salle);

if (!$salle) {
    header('location:liste-salle.php?error=1&msg=Salle non trouvée');
    exit;
}

$result = $salleModel->delete($id_salle);

if ($result !== false) {
    header('location:liste-salle.php');
    exit;
} else {
    header('location:liste-salle.php?error=1&msg=Erreur lors de la suppression');
    exit;
}
?>