<?php

// views/client/dashboard.php
require_once '../../config/check_session.php';


// Vérifier que l'utilisateur est bien un client
requireUserType('client');

$user = getCurrentUser();
error_log("User type: " . ($_SESSION['user']['type'] ?? 'non défini'));

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HotelCam client</title>

    <!-- Bootstrap -->
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    

    <!-- style css -->
    <link rel="stylesheet" href="../../assets/css/style-client.css">

    <!-- Bootstrap JS -->
    <script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>

</head>
<body>

    <div class="container-fluid  overflow-hidden">

        
        
        <!-- container -->
        <div class="row">

            <!-- sider bar -->
            <div class="col-md-2 px-0 bg-dark  text-white h5">

                <?php include "sider-bar.php";  ?>

            </div>

            <div class="col-md-10 px-0 pt-0 ">
                <!-- nav bar -->
                <div class="container-fluid">

                    <div class="row bg-dark1 text-light p-2">
                        <?php include "nav-bar.php";  ?>
                    </div>

                </div>

                <div class="welcome-card mb-4 ">
                    <h2>
                        Bienvenue <?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?> sur HotelCam
                    </h2>
                    <p>
                     Votre plateforme de réservation de chambres et de salles, 
                        conçue pour vous offrir des séjours confortables et des événements mémorables.
                    </p>
                </div>
                <?php $page =  $_GET['page'] ?? "container.php"; include $page; ?>

            </div>

        </div>
    </div>


    <script>
        $(document).ready(function() {
            $(".sous-menu").hide();
            $(".chevron").click(function(){
                $(this).toggleClass("fa-rotation-90");
                $(this).parent().parent().next().slideToggle() 
            });

        });

        // Ajouter dans votre fichier JS global ou dans la page client
        function updateNotificationCount() {
            $.get('../../controlleurs/client/NotificationControllers.php?action=count', function(res) {
                let count = res.count || 0;
                let $badge = $('#notifBadge');
                if (count > 0) {
                    $badge.text(count).show();
                } else {
                    $badge.hide();
                }
            }, 'json');
        }

        // Appeler toutes les 30 secondes
        setInterval(updateNotificationCount, 30000);
        updateNotificationCount();
    </script>

    
    
</body>
</html>


