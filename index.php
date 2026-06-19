<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HotelCam - Offres</title>

    <!-- Bootstrap -->
    <link href="tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Style client -->
    <link rel="stylesheet" href="assets/css/style-client.css">

    <style>
        .hero-section {
            min-height: 80vh;
            background: linear-gradient(135deg, rgba(17, 17, 17, 0.8), rgba(34, 34, 34, 0.8)), url('assets/photo/chambre-7.jpg');
            background-size: cover;
            background-position: center;
            color: white;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.35);
        }
        .hero-content {
            position: relative;
            z-index: 1;
        }
        .hero-search {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            border: 1px solid rgba(255, 153, 0, 0.2);
        }
        .hero-search .form-control,
        .hero-search .form-select {
            border: none;
            border-radius: 16px;
        }
        .hero-search .form-control:focus,
        .hero-search .form-select:focus {
            box-shadow: 0 0 0 0.2rem rgba(255, 153, 0, 0.2);
        }
        .header-search {
            min-height: 44px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        .header-search .form-control,
        .header-search .form-select {
            background: transparent;
            color: #222;
        }
        .header-search .form-control::placeholder {
            color: #6c757d;
        }
        .header-search .form-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }
        .header-search .btn {
            min-width: 70px;
        }
        .card .card-img-top {
            height: 220px;
            object-fit: cover;
        }
        .card-label {
            font-size: 0.85rem;
        }
        .btn-offer {
            min-height: 54px;
        }
        @media (max-width: 767.98px) {
            .hero-search .row > [class*="col-"] {
                flex: 0 0 100%;
                max-width: 100%;
            }
            .hero-search .btn-offer {
                width: 100%;
            }
            .hero-section {
                min-height: auto;
                padding-top: 3rem;
                padding-bottom: 3rem;
            }
            .hero-section h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

    <div class="container-fluid p-0 bg-noir">

        <header class="row gx-0 align-items-center bg-dark1 text-white py-3 px-4">
            <div class="col-auto d-flex align-items-center gap-3">
                <div class="bg-warning text-dark rounded-3 py-2 px-3 fw-bold">HC</div>
                <div>
                    <div class="fw-semibold">Hôtel <span class="text-warning">Cam</span></div>
                </div>
            </div>
            <div class="col d-flex justify-content-end">
                <div class="d-flex gap-2">
                    <a href="views/inscription/inscription-hotel-new.php" class="btn btn-outline-light btn-sm px-4">Publier</a>
                    <a href="views/inscription/inscription-client-new.php" class="btn btn-outline-light btn-sm px-4">S'inscrire</a>
                    <a href="views/inscription/connexion.php" class="btn btn-warning text-dark btn-sm px-4">Se connecter</a>
                </div>
            </div>
        </header>
        <div class="row d-md-none gx-0 px-4 pb-3">
            <div class="col-12">
                <form action="views/client/connexion-client.php" method="GET" class="header-search d-flex align-items-center rounded-4 bg-white shadow-sm p-2" style="gap:0.5rem;">
                    <input type="text" name="ville" class="form-control form-control-sm border-0" placeholder="Ville" aria-label="Ville">
                    <select name="prix" class="form-select form-select-sm border-0" aria-label="Prix max">
                        <option value="">Prix</option>
                        <option value="100">≤ 100?</option>
                        <option value="150">≤ 150?</option>
                        <option value="200">≤ 200?</option>
                    </select>
                    <select name="etoiles" class="form-select form-select-sm border-0" aria-label="Étoiles">
                        <option value="">Étoiles</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                    <button type="submit" class="btn btn-warning btn-sm text-dark px-3">OK</button>
                </form>
            </div>
        </div>

        <main>
            <section class="hero-section position-relative d-flex align-items-center" id="offres">
                <div class="container hero-content py-5">
                    <div class="row align-items-center">
                        <div class="col-lg-6 text-white text-center text-lg-start">
                            <span class="badge bg-warning text-dark mb-3">Offre du moment</span>
                            <h1 class="display-5 fw-bold">Réservez votre chambre idéale dès aujourd’hui.</h1>
                            <p class="lead text-white-75 mt-3">Sélection de chambres très demandées, réservations simples et service client dédié.</p>
                        </div>
                        <div class="col-lg-6 mt-5 mt-lg-0">
                            <div class="position-relative rounded-4 overflow-hidden shadow-lg">
                                <img src="assets/photo/chambre-5.jpg" alt="Chambre HotelCam" class="img-fluid">
                                <div class="position-absolute bottom-0 start-0 w-100 p-4 text-white" style="background: rgba(0,0,0,0.45);">
                                    <h4 class="mb-1">Suite prestige</h4>
                                    <p class="mb-0 small">Vue panoramique et petit-déjeuner inclus.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="container py-5" id="chambres">
                <div class="row mb-5">
                    <div class="col-12">
                        <form action="views/client/connexion-client.php" method="GET" class="bg-light rounded-4 p-5 shadow-sm">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-dark">Ville</label>
                                    <input type="text" name="ville" class="form-control form-control-lg" placeholder="Destination (ex: Douala)" aria-label="Ville">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-dark">Budget max</label>
                                    <select name="prix" class="form-select form-select-lg" aria-label="Budget max">
                                        <option value="">Tous les budgets</option>
                                        <option value="100">Jusqu'à 100€</option>
                                        <option value="150">Jusqu'à 150€</option>
                                        <option value="200">Jusqu'à 200€</option>
                                        <option value="300">Jusqu'à 300€</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-dark">Nombre d'étoiles</label>
                                    <select name="etoiles" class="form-select form-select-lg" aria-label="Étoiles">
                                        <option value="">Toutes les catégories</option>
                                        <option value="3">3 étoiles et plus</option>
                                        <option value="4">4 étoiles et plus</option>
                                        <option value="5">5 étoiles</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-warning text-dark btn-lg w-100 fw-semibold">Rechercher des offres</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="row gy-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 dashboard-card dashboard-card-elegant h-100">
                            <div class="card-img-wrapper">
                                <img src="assets/photo/chambre-1.jpg" class="card-img-top" alt="Chambre standard">
                                <span class="card-badge">Standard</span>
                                <span class="card-label">Lit king size & vue sur la ville</span>
                            </div>
                            <div class="card-body px-0 py-1 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="card-title mb-0">Hotel Cam</h6>
                                    <span class="card-price">80€</span>
                                </div>
                                <p class="card-text small text-muted mb-1">Douala · 3 étoiles</p>
                                <p class="card-text card-desc">Une chambre confortable avec wifi et climatiseur.</p>
                                <a href="views/client/connexion-client.php" class="btn btn-warning btn-sm text-dark mt-auto">Réserver</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 dashboard-card dashboard-card-elegant h-100">
                            <div class="card-img-wrapper">
                                <img src="assets/photo/chambre-2.jpg" class="card-img-top" alt="Chambre confort">
                                <span class="card-badge">Confort</span>
                                <span class="card-label">Balcon privé & petit-déjeuner</span>
                            </div>
                            <div class="card-body px-0 py-1 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="card-title mb-0">Hotel Cam</h6>
                                    <span class="card-price">95€</span>
                                </div>
                                <p class="card-text small text-muted mb-1">Yaoundé · 4 étoiles</p>
                                <p class="card-text card-desc">Idéale pour les couples et les voyages d’affaires.</p>
                                <a href="views/client/connexion-client.php" class="btn btn-warning btn-sm text-dark mt-auto">Réserver</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 dashboard-card dashboard-card-elegant h-100">
                            <div class="card-img-wrapper">
                                <img src="assets/photo/suite-2.jpg" class="card-img-top" alt="Suite premium">
                                <span class="card-badge">Premium</span>
                                <span class="card-label">Terrasse & service VIP</span>
                            </div>
                            <div class="card-body px-0 py-1 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="card-title mb-0">Hotel Cam</h6>
                                    <span class="card-price">170€</span>
                                </div>
                                <p class="card-text small text-muted mb-1">Kribi · 5 étoiles</p>
                                <p class="card-text card-desc">Suite spacieuse avec salon et vue dégagée.</p>
                                <a href="views/client/connexion-client.php" class="btn btn-warning btn-sm text-dark mt-auto">Réserver</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script src="tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
</body>
</html>


