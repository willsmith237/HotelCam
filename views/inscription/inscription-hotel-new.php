<?php
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HotelCam - Demande d'Inscription Hôtel</title>

    <!-- Bootstrap LOCAL -->
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons LOCAL -->
    <link rel="stylesheet"
    href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.min.css">

    <style>
        :root{
            --primary:#ff9800;
        }

        body{
            background:#0d0d0d;
        }

        /* Background principal */
        .hotel-bg{
            background:
            linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)),
            url('../../assets/image/chambre-7.jpg');
            background-size:cover;
            background-position:center;
        }

        /* Background gauche */
        .left-bg{
            background:
            linear-gradient(rgba(0,0,0,0.70), rgba(0,0,0,0.70)),
            url('../../assets/image/chambre-5.jpg');
            background-size:cover;
            background-position:center;
        }

        /* Focus Bootstrap amélioré */
        .form-control:focus,
        .form-select:focus,
        .form-check-input:focus{
            border-color:var(--primary);
            box-shadow:0 0 0 .2rem rgba(255,152,0,.25);
        }

        /* Bouton principal */
        .btn-orange{
            background:var(--primary);
            color:black;
            font-weight:700;
            transition:0.3s;
        }

        .btn-orange:hover{
            background:white;
            transform:translateY(-2px);
        }

        /* Upload */
        .upload-box{
            border:2px dashed rgba(255,255,255,0.2);
            transition:0.3s;
            cursor:pointer;
        }

        .upload-box:hover{
            border-color:var(--primary);
            background:rgba(255,255,255,0.03);
        }

        /* Animation */
        .fade-in{
            animation:fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn{
            from{
                opacity:0;
                transform:translateY(15px);
            }

            to{
                opacity:1;
                transform:translateY(0);
            }
        }
    </style>
</head>

<body>

    <!-- SECTION -->
    <section class="container-fluid min-vh-100 hotel-bg d-flex align-items-center py-4">

        <div class="container">

            <div class="row g-0 rounded-4 overflow-hidden shadow-lg fade-in">

                <!-- LEFT SIDE -->
                <div class="col-lg-5 d-none d-lg-flex left-bg text-white p-5 flex-column justify-content-between">

                    <!-- LOGO -->
                    <div class="d-flex align-items-center gap-3">

                        <div class="bg-warning text-dark fw-bold rounded-3 d-flex justify-content-center align-items-center"
                             style="width:60px;height:60px;">
                            HC
                        </div>

                        <h2 class="fw-light mb-0">
                            Hôtel<span class="text-warning fw-bold fst-italic">Cam</span>
                        </h2>

                    </div>

                    <!-- CONTENT -->
                    <div>

                        <h1 class="display-5 fw-light">
                            Rejoignez la plateforme
                            <span class="text-warning fw-bold fst-italic">
                                HotelCam
                            </span>
                        </h1>

                        <p class="text-light mt-4">
                            Développez votre visibilité,
                            augmentez vos réservations
                            et gérez votre hôtel avec notre
                            solution premium.
                        </p>

                        <!-- FEATURES -->
                        <div class="row g-3 mt-4">

                            <div class="col-6">

                                <div class="bg-white bg-opacity-10 rounded-4 p-3 h-100">

                                    <i class="bi bi-building text-warning fs-3"></i>

                                    <h5 class="mt-3">
                                        Gestion Hôtel
                                    </h5>

                                    <p class="small text-light mb-0">
                                        Gérez vos chambres et réservations.
                                    </p>

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="bg-white bg-opacity-10 rounded-4 p-3 h-100">

                                    <i class="bi bi-graph-up-arrow text-warning fs-3"></i>

                                    <h5 class="mt-3">
                                        Plus de Clients
                                    </h5>

                                    <p class="small text-light mb-0">
                                        Touchez plus de voyageurs.
                                    </p>

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="bg-white bg-opacity-10 rounded-4 p-3 h-100">

                                    <i class="bi bi-credit-card text-warning fs-3"></i>

                                    <h5 class="mt-3">
                                        Paiement Sécurisé
                                    </h5>

                                    <p class="small text-light mb-0">
                                        Transactions rapides et sûres.
                                    </p>

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="bg-white bg-opacity-10 rounded-4 p-3 h-100">

                                    <i class="bi bi-star-fill text-warning fs-3"></i>

                                    <h5 class="mt-3">
                                        Offre Premium
                                    </h5>

                                    <p class="small text-light mb-0">
                                        Accédez aux services VIP.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- RIGHT SIDE -->
                <div class="col-lg-7 bg-dark text-white p-4 p-md-5">

                    <h2 class="fw-bold">
                        Demande d'Inscription Hôtel
                    </h2>

                    <p class="text-secondary mb-4">
                        Remplissez ce formulaire pour intégrer votre hôtel.
                    </p>

                    <!-- FORM -->
                    <form action="../../controlleurs/hotelcontrollers/HotelControllers.php?action=create" 
                    enctype="multipart/form-data" method="POST">
                        <div class="row g-3">
                            <!-- HOTEL -->
                            <div class="col-md-6">
                                <label class="form-label">Nom de l'Hôtel</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-black border-0 text-warning">
                                        <i class="bi bi-building"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control bg-black text-white border-0 p-3" 
                                           placeholder="Ex: Hôtel Franco" name="nom_hotel" required>
                                </div>
                            </div>

                            <!-- OWNER -->
                            <div class="col-md-6">
                                <label class="form-label"> nombre d'etoile </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-black border-0 text-warning">
                                        <i class="bi bi-person-fill"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control bg-black text-white border-0 p-3"
                                           placeholder="Nombre d'étoiles" name="nombre_etoile" required>
                                </div>
                            </div>

                            
                            <!-- PHONE -->
                            <div class="col-md-6">
                                <label class="form-label">nombre de chambre
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-black border-0 text-warning">
                                        <i class="bi bi-telephone-fill"></i>
                                    </span>
                                    <input type="tel"
                                           class="form-control bg-black text-white border-0 p-3" 
                                           placeholder="Nombre de chambres" name="nombre_chambre" required>
                                </div>
                            </div>

                            <!-- CITY -->
                            <div class="col-md-6">
                                <label class="form-label"> Ville</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-black border-0 text-warning">
                                        <i class="bi bi-telephone-fill"></i>
                                    </span>
                                    <input type="tel"
                                           class="form-control bg-black text-white border-0 p-3" 
                                           placeholder="+237 6XX XXX XXX" name="ville" required>
                                </div>
                            </div>

                            <!-- TYPE -->
                            <div class="col-md-6">
                                <label class="form-label">region</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-black border-0 text-warning">
                                        <i class="bi bi-telephone-fill"></i>
                                    </span>
                                    <input type="tel"
                                           class="form-control bg-black text-white border-0 p-3" 
                                           placeholder="+237 6XX XXX XXX" name="region" required>
                                </div>
                            </div>

                            <!-- DESCRIPTION -->
                            <div class="col-12">
                                <label class="form-label"> Description</label>
                                <textarea class="form-control bg-black text-white border-0 p-3"
                                          rows="5" 
                                          placeholder="Décrivez votre établissement..." name="descriptions"></textarea>
                            </div>

                            <!-- UPLOAD -->
                            <div class="col-12">
                                <label class="form-label">Documents</label>
                                <input type="file" class="form-control bg-secondary"  name="documents" 
                                placeholder="Licence, photos, registre de commerce..." required>
                            </div>

                            <!-- CHECKBOX -->
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox">
                                    <label class="form-check-label text-secondary">
                                        J'accepte les conditions d'utilisation
                                        et la politique de confidentialité.
                                    </label>
                                </div>
                            </div>

                            <!-- BUTTON -->
                            <div class="col-12">
                                <button class="btn btn-orange w-100 p-3 rounded-3" type="submit" name="action">
                                     Envoyer la Demande</button>
                            </div>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </section>

    <!-- Bootstrap JS -->
    <script src="bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>

</body>
</html>