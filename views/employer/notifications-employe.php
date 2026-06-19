<?php                                     
// views/employe/notifications-employe.php
require_once __DIR__ . '/../../config/check_session.php';
require_once __DIR__ . '/../../controlleurs/package.php';

requireUserType('employe');

$user = getCurrentUser();
$notificationModel = new NotificationModels();
$notifications = $notificationModel->findByHotel($user['id_hotel']);
$nonLuCount = $notificationModel->countNonLuByHotel($user['id_hotel']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Notifications - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; font-family: 'Poppins', sans-serif; }
        .container { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); margin-top: 30px; }
        .page-title { color: #ff9800; font-weight: 600; border-left: 4px solid #ff9800; padding-left: 15px; }
        .btn-back { background: #6c757d; color: white; border-radius: 8px; padding: 8px 20px; text-decoration: none; }
        .notif-card { background: #f8f9fa; border-radius: 10px; margin-bottom: 12px; border-left: 4px solid #ff9800; cursor: pointer; }
        .notif-card.lu { border-left-color: #ddd; opacity: 0.7; }
        .notif-card:hover { transform: translateX(5px); background: #fff3cd; }
        .badge-nouveau { background: #ff9800; color: black; padding: 2px 8px; border-radius: 20px; font-size: 10px; }
        .btn-marquer { background: #ff9800; color: black; border: none; padding: 5px 15px; border-radius: 6px; font-size: 12px; }
        .btn-marquer:hover { background: #e68900; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">
            <i class="bi bi-bell-fill text-warning me-2"></i> Notifications
            <?php if ($nonLuCount > 0): ?>
                <span class="badge bg-danger ms-2"><?php echo $nonLuCount; ?> non lue(s)</span>
            <?php endif; ?>
        </h2>
        <div>
            <a href="../../controlleurs/employercontrollers/NotificationEmployerControllers.php?action=marquer_tout" class="btn-marquer me-2">
                <i class="bi bi-check2-all"></i> Tout marquer lu
            </a>
            <a href="employer.php?page=container.php" class="btn-back"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Toutes les notifications ont été marquées comme lues.</div>
    <?php endif; ?>

    <div id="notificationsList">
        <?php if ($notifications && count($notifications) > 0): ?>
            <?php foreach ($notifications as $notif): ?>
                <div class="notif-card p-3 <?php echo $notif->statut; ?>" data-id="<?php echo $notif->id_notification; ?>">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <?php if ($notif->statut == 'non_lu'): ?>
                                <span class="badge-nouveau">Nouveau</span>
                            <?php endif; ?>
                            <strong><?php echo htmlspecialchars($notif->titre); ?></strong>
                            <small class="text-muted ms-2"><?php echo date('d/m/Y H:i', strtotime($notif->date_notification)); ?></small>
                            <p class="text-secondary mb-1"><?php echo nl2br(htmlspecialchars($notif->messages)); ?></p>
                            <?php if ($notif->client_prenom): ?>
                                <small class="text-muted"><i class="bi bi-person"></i> Client: <?php echo htmlspecialchars($notif->client_prenom . ' ' . $notif->client_nom); ?></small>
                            <?php endif; ?>
                        </div>
                        <?php if ($notif->statut == 'non_lu'): ?>
                            <button class="btn btn-sm btn-outline-warning" onclick="marquerLu(<?php echo $notif->id_notification; ?>, this)">Marquer lu</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-secondary text-center py-5">
                <i class="bi bi-inbox fs-1"></i>
                <p>Aucune notification pour le moment.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>
<script>
function marquerLu(id, btn) {
    $.post('../../controlleurs/employercontrollers/NotificationEmployerControllers.php?action=marquer_lu', { id: id }, function(res) {
        if (res.success) {
            $(btn).closest('.notif-card').removeClass('non_lu').addClass('lu');
            $(btn).remove();
        }
    }, 'json');
}
</script>
</body>
</html>