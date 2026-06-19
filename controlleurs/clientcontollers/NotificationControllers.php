<?php
// controlleurs/clientcontollers/NotificationControllers.php
session_start();
require_once __DIR__ . '/../package.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'count') {
    if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'client') {
        echo json_encode(['success' => false, 'count' => 0]);
        exit;
    }
    
    $notificationModel = new NotificationModels();
    $count = $notificationModel->countNonLu($_SESSION['user']['id']);
    echo json_encode(['success' => true, 'count' => $count]);
    exit;
}

if ($action == 'marquer_lu') {
    if (!isset($_SESSION['user'])) {
        echo json_encode(['success' => false]);
        exit;
    }
    
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    if ($id) {
        $notificationModel = new NotificationModels();
        $result = $notificationModel->marquerCommeLu($id);
        echo json_encode(['success' => $result]);
        exit;
    }
    echo json_encode(['success' => false]);
    exit;
}
?>