<?php


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HotelCam - Connexion</title>

    <!-- Bootstrap LOCAL -->
    <link rel="stylesheet" href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css">

    <!-- Bootstrap Icons LOCAL -->
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">

    <style>
        :root {
            --primary: #ff9800;
        }

        body {
            background: #0d0d0d;
        }

        .bg-login {
            background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)),
                        url('../../assets/image/chambre-7.jpg');
            background-size: cover;
            background-position: center;
        }

        .card-login {
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-orange {
            background: var(--primary);
            color: black;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-orange:hover {
            background: white;
            transform: translateY(-2px);
        }

        .input-focus:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 .2rem rgba(255,152,0,.25);
        }

        .social-btn:hover {
            background: var(--primary);
            color: black;
            transform: scale(1.05);
        }
    </style>
</head>

<body>

<div class="container-fluid vh-100 bg-login d-flex align-items-center justify-content-center">

    <div class="container bg-dark text-white rounded-4 shadow-lg overflow-hidden card-login">

        <div class="row g-0">

            <!-- LEFT SIDE -->
            <div class="col-md-6 d-none d-lg-flex flex-column justify-content-center p-5 text-white"
                 style="background: linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.7)),
                 url('../../assets/image/chambre-5.jpg');
                 background-size:cover;background-position:center;">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bg-warning text-dark fw-bold rounded-3 d-flex justify-content-center align-items-center"
                         style="width:55px;height:55px;">
                        HC
                    </div>
                    <h2 class="fw-light mb-0">Hôtel <span class="text-warning fw-bold fst-italic">Cam</span></h2>
                </div>

                <h1 class="display-5 fw-light">
                    Bon retour sur <span class="text-warning fw-bold">HotelCam</span>
                </h1>

                <p class="text-secondary mt-3">
                    Connectez-vous pour gérer vos réservations et découvrir des hôtels premium.
                </p>

                <div class="mt-4 d-flex gap-3 flex-wrap">

                    <div class="bg-white bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-lock-fill text-warning"></i>
                        <div>Sécurisé</div>
                    </div>

                    <div class="bg-white bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-speedometer2 text-warning"></i>
                        <div>Rapide</div>
                    </div>

                    <div class="bg-white bg-opacity-10 p-3 rounded-3">
                        <i class="bi bi-star-fill text-warning"></i>
                        <div>VIP</div>
                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="col-md-6 col-12 p-4 p-md-5 bg-dark text-white">

                <h2 class="fw-bold">Connexion</h2>
                <p class="text-secondary">Accédez à votre compte HotelCam</p>

                <form action="../../controlleurs/connexioncontrollers/LoginController.php?action=login" 
                    enctype="multipart/form-data" method="POST">
                    <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                class="form-control bg-black text-white border-0 input-focus p-3"
                                placeholder="email@example.com" name="email">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mot de passe</label>
                            <input type="password"
                                class="form-control bg-black text-white border-0 input-focus p-3"
                                placeholder="****" name="mot_passe">
                        </div>
                        

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox">
                                <label class="form-check-label text-secondary">
                                    Se souvenir de moi
                                </label>
                            </div>

                            <a href="#" class="text-warning text-decoration-none">
                                Mot de passe oublié ?
                            </a>

                        </div>

                        <button class="btn btn-orange w-100 p-3 rounded-3" type="submit" name="action">
                            Se connecter
                        </button>

                    </form>

                    <!-- SOCIAL -->
                    <div class="text-center mt-4 text-secondary">
                        Ou continuer avec
                    </div>

                    <div class="d-flex gap-3 mt-3">

                        <button class="btn btn-dark w-100 social-btn">
                            <i class="bi bi-google"></i>
                        </button>


                        <button class="btn btn-dark w-100 social-btn">
                            <i class="bi bi-apple"></i>
                        </button>

                    </div>

                    <p class="text-center mt-4 text-secondary">
                        Pas encore de compte ?
                        <a href="inscription-client-new.html" class="text-warning text-decoration-none">S'inscrire</a>
                    </p>

                </div>

            </div>

        </div>

    </div>

    <script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
