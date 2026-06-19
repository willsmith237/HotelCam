<?php
// views/employer/supprimer-chambre.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';
requireUserType('employe');

$id_chambre = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_chambre === 0) {
    header('location:liste-chambres.php?error=1&msg=ID de chambre invalide');
    exit;
}

$chambreModel = new ChambreModels();
$chambre = $chambreModel->find($id_chambre);

if (!$chambre) {
    header('location:liste-chambres.php?error=1&msg=Chambre non trouvée');
    exit;
}

$result = $chambreModel->delete($id_chambre);

if ($result !== false) {
    header('location:liste-chambres.php?success=1&msg=Chambre supprimée avec succès');
    exit;
} else {
    header('location:liste-chambres.php?error=1&msg=Erreur lors de la suppression');
    exit;
}
?>