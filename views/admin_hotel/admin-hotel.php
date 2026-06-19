<?php

// views/client/dashboard.php
require_once '../../config/check_session.php';

// Vérifier que l'utilisateur est bien un client
requireUserType('admin');

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HotelCam admin hotel</title>

    <!-- Bootstrap -->
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    

    <!-- style css -->
    <link rel="stylesheet" href="../../assets/css/style-admin.css">

    <!-- Bootstrap JS -->
    <script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>

</head>
<body>

    <div class="container-fluid  overflow-hidden">

        <!-- nav bar -->
        <div class="row bg-dark1 text-light p-2">

            <?php include "nav-bar.php";  ?>

        </div>
        
        <!-- container -->
        <div class="row">

            <!-- sider bar -->
            <div class="col-md-3 px-0 bg-dark  text-white h5">

                <?php include "sider-bar.php";  ?>

            </div>

            <div class="col-md-9 px-0 pt-2 ">

                <?php $page =  $_GET['page'] ?? "container.php"; include $page; ?>

            </div>

        </div>
    </div>

    <!-- <script>
        $(document).ready(function() {
            $(".sous-menu").hide();
            $(".chevron").click(function(){
                $(this).toggleClass("fa-rotation-90");
                $(this).parent().parent().next().slideToggle() 
            });

        });
    </script> -->
    
</body>
</html>