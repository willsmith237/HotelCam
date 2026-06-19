<?php
// controlleurs/employer/NotificationEmployerControllers.php
session_start();
require_once __DIR__ . '/../package.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'liste') {
    if (!isset($_SESSION['user']) || ($_SESSION['user']['type'] !== 'admin' && $_SESSION['user']['type'] !== 'employe')) {
        header('Location: ../../views/inscription/connexion.php');
        exit;
    }
    
    $id_hotel = $_SESSION['user']['id_hotel'];
    $notificationModel = new NotificationModels();
    $notifications = $notificationModel->findByHotel($id_hotel);
    $nonLuCount = $notificationModel->countNonLuByHotel($id_hotel);
    
    include '../../views/employer/notifications-employe.php';
    exit;
}

if ($action == 'marquer_lu') {
    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false]);
        exit;
    }
    
    $id_notification = isset($_POST['id']) ? intval($_POST['id']) : 0;
    if ($id_notification) {
        $notificationModel = new NotificationModels();
        $result = $notificationModel->marquerCommeLu($id_notification);
        echo json_encode(['success' => $result]);
        exit;
    }
    echo json_encode(['success' => false]);
    exit;
}

if ($action == 'marquer_tout') {
    if (!isset($_SESSION['user']) || ($_SESSION['user']['type'] !== 'admin' && $_SESSION['user']['type'] !== 'employe')) {
        header('Location: ../../views/inscription/connexion.php');
        exit;
    }
    
    $id_hotel = $_SESSION['user']['id_hotel'];
    $notificationModel = new NotificationModels();
    $notificationModel->marquerToutCommeLuParHotel($id_hotel);
    
    header('Location: ../../controlleurs/employercontrollers/NotificationEmployerControllers.php?action=liste&success=1');
    exit;
}

if ($action == 'count') {
    if (!isset($_SESSION['user']) || ($_SESSION['user']['type'] !== 'admin' && $_SESSION['user']['type'] !== 'employe')) {
        echo json_encode(['success' => false, 'count' => 0]);
        exit;
    }
    
    $id_hotel = $_SESSION['user']['id_hotel'];
    $notificationModel = new NotificationModels();
    $count = $notificationModel->countNonLuByHotel($id_hotel);
    
    echo json_encode(['success' => true, 'count' => $count]);
    exit;
}
?>