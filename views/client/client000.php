<?php

// views/client/dashboard.php
require_once '../../config/check_session.php';

// Vérifier que l'utilisateur est bien un client
requireUserType('client');

$user = getCurrentUser();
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

    <div class="container-fluid overflow-hidden bg-noir">

        <!-- nav bar -->
        <div class="row bg-dark1 text-light p-2">

            <div class="col-md-2">
                <span> <i class="fw-bold bg-warning text-dark mx-2 rounded-1 py-1 px-1 text-center">HC</i> Hôtel<span class="text-warning">Cam</span></span>
            </div>

            <div class="col-md-1 ">
                <i class="bi bi-list h4"></i>
            </div>
            <div class="col-md-8"></div>

            <div class="col-md-1">
                <i class="bi bi-bell-fill h4"></i>
                <i class="bi bi-person-circle h4"></i>
            </div>

        </div>
        
        <!-- container -->
        <div class="row">

            <!-- sider bar -->
            <div class="col-md-3 px-0 bg-dark vh-100 text-white h5">

                <div class="row mt-5 text-center">
                    <div class="col-md-4"></div>
                    <div class="col-md-4">
                        <i class="fw-bold bg-warning text-dark mx-2 rounded-circle py-3 px-3 text-center">HC</i>
                    </div>
                    <div class="col-md-4"></div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-3"></div>
                    <div class="col-md-6 h2">
                        <span>Hôtel<span class="text-warning">Cam</span></span>
                    </div>
                    <div class="col-md-3"></div>
                </div>

                <div class="row shadow py-1 mb-3 mt-3 pl-2 mr-5 bg-side-bar-text menu-item">
                    <div class="col-md-2"><i class="bi bi-house-door-fill"></i></div>
                    <div class="col-md-8 pl-1 px-00"><a href="#" class="text-decoration-none text-white">Acceuil</a></div>
                </div>

                
                <div class="row shadow py-1 mb-3 mt-3 pl-2 mr-5 bg-side-bar-text menu-item">
                     <div class="col-md-2"><i class="bi bi-calendar-check"></i></div>
                     <div class="col-md-8 pl-1 px-0">Réservations</div>
                </div>
                
                <div class="row shadow py-1 mb-3 mt-3 pl-2 mr-5 bg-side-bar-text menu-item">
                       <div class="col-md-2"><i class="bi bi-people-fill"></i></div>
                       <div class="col-md-8 pl-1 px-0">Clients</div>
                </div>
                   
                <div class="row shadow py-1 mb-3 mt-3 pl-2 mr-5 bg-side-bar-text menu-item" >
                       <div class="col-md-2"><i class="bi bi-door-open-fill"></i></div>
                       <div class="col-md-8 pl-1 px-0">Chambres</div>
                </div>
            
                <div class="row shadow py-1 mb-3 mt-3 pl-2 mr-5 bg-side-bar-text menu-item">
                       <div class="col-md-2"><i class="bi bi-credit-card-fill"></i></div>
                       <div class="col-md-8 pl-1 px-0">Paiements</div>
                </div>
                
                <div class="row shadow py-1 mb-3 mt-3 pl-2 mr-5 bg-side-bar-text menu-item">
                       <div class="col-md-2"><i class="bi bi-cup-hot"></i></div>
                       <div class="col-md-8 pl-1 px-0">restaurant</div>
                </div>

                <div class="row shadow py-1 mb-3 mt-3 pl-2 mr-5 bg-side-bar-text menu-item">
                    <div class="col-md-2"><i class="bi bi-gear-fill"></i></div>
                    <div class="col-md-8 pl-1 px-0"><a href="#" class="text-decoration-none text-white">Paramètres</a></div>
                </div>

            </div>

            <!-- container principale -->
            <div class="col-md-9 px-0 pt-2 ">
                
                 <div class="row">
                    <div class="col-md-1"></div>
                    <div class="col-md-11 pl-0 text-warning h2 my-2" id="text-1" >suites</div>
                </div>

                <div class="row mt-3 mb-3">
                    <div class="col-md-1"></div>

                    <div class="col-md-3 px-0 pr-1 mr-5">
                        <div class="card border-0 dashboard-card dashboard-card-elegant">
                            <div class="card-img-wrapper">
                                <img src="../../assets/photo/suite-2.jpg" class="card-img-top" alt="card-img-top">
                                <span class="card-badge">Suite premium</span>
                                <span class="card-label">Vue terrasse & petit-déjeuner inclus</span>
                            </div>
                            <div class="card-body px-0 py-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="card-title mb-0">Hôtel Lumière</h6>
                                    <span class="card-price">120€</span>
                                </div>
                                <p class="card-text small text-muted mb-1">2ème étage · Chambre climatisée</p>
                                <p class="card-text card-desc">Ambiance élégante, espace détente et service 5 étoiles.</p>
                                <div class="card-meta d-flex justify-content-between mt-3">
                                    <span><i class="bi bi-star-fill text-warning"></i> 4,8</span>
                                    <span><i class="bi bi-door-open-fill"></i> 1 chambre</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 px-0 pr-1 ms-4">
                        <div class="card border-0 dashboard-card dashboard-card-elegant">
                            <div class="card-img-wrapper">
                                <img src="../../assets/photo/suite-3.jpg" class="card-img-top" alt="card-img-top">
                                <span class="card-badge">Suite premium</span>
                                <span class="card-label">Vue terrasse & petit-déjeuner inclus</span>
                            </div>
                            <div class="card-body px-0 py-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="card-title mb-0">Hôtel Lumière</h6>
                                    <span class="card-price">120€</span>
                                </div>
                                <p class="card-text small text-muted mb-1">2ème étage · Chambre climatisée</p>
                                <p class="card-text card-desc">Ambiance élégante, espace détente et service 5 étoiles.</p>
                                <div class="card-meta d-flex justify-content-between mt-3">
                                    <span><i class="bi bi-star-fill text-warning"></i> 4,8</span>
                                    <span><i class="bi bi-door-open-fill"></i> 1 chambre</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 px-0 pr-1 ms-4">
                        <div class="card border-0 dashboard-card dashboard-card-elegant">
                            <div class="card-img-wrapper">
                                <img src="../../assets/photo/suite-4.jpg" class="card-img-top" alt="card-img-top">
                                <span class="card-badge">Suite premium</span>
                                <span class="card-label">Vue terrasse & petit-déjeuner inclus</span>
                            </div>
                            <div class="card-body px-0 py-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="card-title mb-0">Hôtel Lumière</h6>
                                    <span class="card-price">120€</span>
                                </div>
                                <p class="card-text small text-muted mb-1">2ème étage · Chambre climatisée</p>
                                <p class="card-text card-desc">Ambiance élégante, espace détente et service 5 étoiles.</p>
                                <div class="card-meta d-flex justify-content-between mt-3">
                                    <span><i class="bi bi-star-fill text-warning"></i> 4,8</span>
                                    <span><i class="bi bi-door-open-fill"></i> 1 chambre</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-1"></div>
                </div>

                  <hr class="text-warning">

                 <div class="row">
                    <div class="col-md-1"></div>
                    <div class="col-md-11 pl-0 text-warning h2 my-2" id="text-1" >chambres</div>
                 </div>

                <div class="row mt-3 mb-3">
                    <div class="col-md-1"></div>

                    <div class="col-md-3 px-0 pr-1 mr-5">
                        <div class="card border-0 dashboard-card dashboard-card-elegant">
                            <div class="card-img-wrapper">
                                <img src="../../assets/photo/chambre-1.jpg" class="card-img-top" alt="card-img-top">
                                <span class="card-badge">Suite premium</span>
                                <span class="card-label">Vue terrasse & petit-déjeuner inclus</span>
                            </div>
                            <div class="card-body px-0 py-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="card-title mb-0">Hôtel Lumière</h6>
                                    <span class="card-price">120€</span>
                                </div>
                                <p class="card-text small text-muted mb-1">2ème étage · Chambre climatisée</p>
                                <p class="card-text card-desc">Ambiance élégante, espace détente et service 5 étoiles.</p>
                                <div class="card-meta d-flex justify-content-between mt-3">
                                    <span><i class="bi bi-star-fill text-warning"></i> 4,8</span>
                                    <span><i class="bi bi-door-open-fill"></i> 1 chambre</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 px-0 pr-1 ms-4">
                        <div class="card border-0 dashboard-card dashboard-card-elegant">
                            <div class="card-img-wrapper">
                                <img src="../../assets/photo/chambre-1.jpg" class="card-img-top" alt="card-img-top">
                                <span class="card-badge">Suite premium</span>
                                <span class="card-label">Vue terrasse & petit-déjeuner inclus</span>
                            </div>
                            <div class="card-body px-0 py-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="card-title mb-0">Hôtel Lumière</h6>
                                    <span class="card-price">120€</span>
                                </div>
                                <p class="card-text small text-muted mb-1">2ème étage · Chambre climatisée</p>
                                <p class="card-text card-desc">Ambiance élégante, espace détente et service 5 étoiles.</p>
                                <div class="card-meta d-flex justify-content-between mt-3">
                                    <span><i class="bi bi-star-fill text-warning"></i> 4,8</span>
                                    <span><i class="bi bi-door-open-fill"></i> 1 chambre</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 px-0 pr-1 ms-4">
                        <div class="card border-0 dashboard-card dashboard-card-elegant">
                            <div class="card-img-wrapper">
                                <img src="../../assets/photo/chambre-1.jpg" class="card-img-top" alt="card-img-top">
                                <span class="card-badge">Suite premium</span>
                                <span class="card-label">Vue terrasse & petit-déjeuner inclus</span>
                            </div>
                            <div class="card-body px-0 py-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="card-title mb-0">Hôtel Lumière</h6>
                                    <span class="card-price">120€</span>
                                </div>
                                <p class="card-text small text-muted mb-1">2ème étage · Chambre climatisée</p>
                                <p class="card-text card-desc">Ambiance élégante, espace détente et service 5 étoiles.</p>
                                <div class="card-meta d-flex justify-content-between mt-3">
                                    <span><i class="bi bi-star-fill text-warning"></i> 4,8</span>
                                    <span><i class="bi bi-door-open-fill"></i> 1 chambre</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-1"></div>
                </div>

                <hr class="text-warning">
                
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
    </script>

    
    
</body>
</html>