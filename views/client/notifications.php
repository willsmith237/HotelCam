<?php
// views/client/notifications.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';

requireUserType('client');

$user = getCurrentUser();
$notificationModel = new NotificationModels();
$notifications = $notificationModel->findByClient($user['id']);

// Marquer toutes les notifications comme lues
if (isset($_GET['marquer_tout']) && $_GET['marquer_tout'] == 1) {
    // Vérifier si la méthode existe avant de l'appeler
    if (method_exists($notificationModel, 'marquerToutCommeLu')) {
        $notificationModel->marquerToutCommeLu($user['id']);
    } else {
        // Alternative : marquer une par une
        foreach ($notifications as $notif) {
            if ($notif->statut == 'non_lu') {
                $notificationModel->marquerCommeLu($notif->id_notification);
            }
        }
    }
    header('Location: notifications.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes notifications - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <style>
        body { background: #4a4a4a; font-family: 'Poppins', sans-serif; }
        .notif-card { background: #1a1a1a; border-radius: 12px; margin-bottom: 12px; transition: 0.3s; cursor: pointer; }
        .notif-card:hover { transform: translateX(5px); background: #252525; }
        .notif-card.non_lu { border-left: 4px solid #ff9800; }
        .notif-card.lu { opacity: 0.7; }
        .btn-marquer { background: #ff9800; color: black; border: none; padding: 5px 15px; border-radius: 6px; }
        .btn-marquer:hover { background: #e68900; }
        .btn-marquer-tout { background: #ff9800; color: black; border: none; padding: 5px 15px; border-radius: 6px; text-decoration: none; }
        .btn-marquer-tout:hover { background: #e68900; color: black; }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-warning">
            <i class="bi bi-bell-fill"></i> Mes notifications
            <span id="notifCount" class="badge bg-danger ms-2"></span>
        </h2>
        <div>
            <a href="?marquer_tout=1" class="btn-marquer-tout me-2" onclick="return confirm('Marquer toutes les notifications comme lues ?')">
                Tout marquer comme lu
            </a>
            <a href="client.php" class="btn btn-secondary">Retour</a>
        </div>
    </div>
    
    <div id="notificationsList">
        <?php if ($notifications && count($notifications) > 0): ?>
            <?php foreach ($notifications as $notif): ?>
                <div class="notif-card p-3 <?php echo $notif->statut; ?>" data-id="<?php echo $notif->id_notification; ?>">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <?php if ($notif->statut == 'non_lu'): ?>
                                    <span class="badge bg-warning text-dark">Nouveau</span>
                                <?php endif; ?>
                                <strong class="text-white"><?php echo htmlspecialchars($notif->titre); ?></strong>
                                <small class="text-secondary ms-auto">
                                    <?php echo date('d/m/Y H:i', strtotime($notif->date_notification)); ?>
                                </small>
                            </div>
                            <p class="text-secondary mb-1"><?php echo nl2br(htmlspecialchars($notif->messages)); ?></p>
                            <?php if ($notif->nom_hotel): ?>
                                <small class="text-muted">
                                    <i class="bi bi-building"></i> <?php echo htmlspecialchars($notif->nom_hotel); ?>
                                </small>
                            <?php endif; ?>
                        </div>
                        <?php if ($notif->statut == 'non_lu'): ?>
                            <button class="btn btn-sm btn-outline-warning" onclick="marquerLu(<?php echo $notif->id_notification; ?>, this)">
                                <i class="bi bi-check2"></i> Marquer lu
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-secondary text-center py-5">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2">Aucune notification</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>
<script>
    function updateNotifCount() {
        $.get('../../controlleurs/clientcontollers/NotificationControllers.php?action=count', function(res) {
            let count = res.count || 0;
            let $badge = $('#notifCount');
            if (count > 0) {
                $badge.text(count).show();
            } else {
                $badge.hide();
            }
        }, 'json');
    }
    
    function marquerLu(id, btn) {
        $.post('../../controlleurs/clientcontollers/NotificationControllers.php?action=marquer_lu', { id: id }, function(res) {
            if (res.success) {
                $(btn).closest('.notif-card').removeClass('non_lu').addClass('lu');
                $(btn).remove();
                updateNotifCount();
            }
        }, 'json');
    }
    
    $(document).ready(function() {
        updateNotifCount();
        
        // Marquer comme lu en cliquant sur la notification
        $('.notif-card').click(function(e) {
            if ($(e.target).is('button')) return;
            let id = $(this).data('id');
            if ($(this).hasClass('non_lu')) {
                marquerLu(id, $(this).find('button'));
            }
        });
    });
</script>
</body>
</html>