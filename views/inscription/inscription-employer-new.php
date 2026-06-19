<?php 

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HotelCam - employer hotel</title>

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

        .bg-overlay {
            background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)),
                        url('../../assets/image/chambre-7.jpg');
            background-size: cover;
            background-position: center;
        }

        .left-bg {
            background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
                        url('../../assets/image/chambre-5.jpg');
            background-size: cover;
            background-position: center;
        }

        .input-focus:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 .2rem rgba(255,152,0,.25);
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

        .social-btn:hover {
            background: var(--primary);
            color: black;
            transform: scale(1.05);
        }

        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<div class="container-fluid vh-100 bg-overlay d-flex align-items-center">

    <div class="container shadow-lg rounded-4 overflow-hidden bg-dark fade-in">

        <div class="row g-0">

            <!-- LEFT SIDE -->
            <div class="col-lg-6 d-none d-lg-flex left-bg text-white p-5 flex-column justify-content-between">

                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning text-dark fw-bold rounded-3 d-flex justify-content-center align-items-center"
                         style="width:55px;height:55px;">
                        HC
                    </div>
                    <h2 class="fw-light mb-0">Hôtel <span class="text-warning fw-bold fst-italic">Cam</span></h2>
                </div>

                <div>
                    <h1 class="display-5 fw-light">
                        Rejoignez <span class="text-warning fw-bold fst-italic">HotelCam</span>
                    </h1>

                    <p class="text-light mt-3">
                        Réservez des hôtels premium et profitez d’expériences luxueuses partout.
                    </p>

                    <div class="d-flex gap-2 mt-4 flex-wrap">

                        <div class="bg-white bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-building text-warning"></i>
                            <div>Hôtels Premium</div>
                        </div>

                        <div class="bg-white bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-shield-lock text-warning"></i>
                            <div>Sécurisé</div>
                        </div>

                        <div class="bg-white bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <div>VIP</div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="col-lg-6 col-12 p-4 p-md-5 bg-dark text-white">

<h2 class="fw-bold">Créer un compte</h2>
                <p class="text-secondary">Inscrivez-vous pour commencer vos réservations.</p>

                <form action="../../controlleurs/employercontrollers/EmployerControllers.php?action=create" 
                    enctype="multipart/form-data" method="POST">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nom </label>
                            <input type="text"  name="nom" required class="form-control bg-black text-white border-0 input-focus" 
                            placeholder="Votre nom">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Prénom</label>
                            <input type="text" name="prenom" required class="form-control bg-black text-white border-0 input-focus" 
                            placeholder="Votre prénom">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" required class="form-control bg-black text-white border-0 input-focus" 
                            placeholder="email@example.com">
                        </div>

                        <div class="col-12">
                            <label class="form-label">fonction</label>
                            <input type="email" name="fonction" required class="form-control bg-black text-white border-0 input-focus" 
                            placeholder="EX:hotesse">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" name="telephone" required class="form-control bg-black text-white border-0 input-focus"
                                   placeholder="+237 6XX XXX XXX">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nom de l'hotel</label>
                            <input type="text" required name="nom_hotel" class="form-control bg-black text-white border-0 input-focus" placeholder="Votre nom">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" name="mot_passe" required class="form-control bg-black text-white border-0 input-focus"
                                   placeholder="****">
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox">
                                <label class="form-check-label text-secondary">
                                    J'accepte les conditions d'utilisation
                                </label>
                            </div>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-orange w-100 p-3 rounded-3" type="submit" name="action">Créer un compte
                                <!-- <a href="connexion-client.html" class="text-black text-decoration-none"></a> -->
                            </button>
                        </div>

                    </div>
                </form>

                <!-- SOCIAL -->
                <div class="text-center mt-4 text-secondary">Ou continuer avec</div>

                <div class="d-flex gap-3 mt-3">
                    <button class="btn btn-dark w-100 social-btn">
                        <i class="bi bi-google"></i>
                    </button>
                    
                    <button class="btn btn-dark w-100 social-btn">
                        <i class="bi bi-apple"></i>
                    </button>
                </div>

                <p class="text-center mt-4 text-secondary">
                    Vous avez déjà un compte ?
                    <a href="connexion-client.html" class="text-warning text-decoration-none">Connexion</a>
                </p>

            </div>

        </div>
    </div>

</div>

<script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
<script src=""></script>
</body>
</html>
