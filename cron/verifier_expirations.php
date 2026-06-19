<?php
// cron/verifier_expirations.php - À exécuter toutes les minutes
require_once __DIR__ . '/../controlleurs/package.php';

$reservationModel = new ReservationModels();
$reservationModel->verifierExpirations();

?>