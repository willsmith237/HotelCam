<?php
// views/client/dashboard.php
require_once __DIR__ . '/../../config/check_session.php';
require_once __DIR__ . '/../../controlleurs/package.php';

requireUserType('client');

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HotelCam - Espaces disponibles</title>

    <!-- Bootstrap -->
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome (pour les étoiles) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* =========================================
           RESET & BODY
        ========================================= */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(to bottom right, #f8f9fb, #eef5ff);
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            color: #111;
        }

        /* =========================================
           VARIABLES
        ========================================= */
        :root {
            --primary: #ff9900;
            --primary-dark: #ff7700;
            --dark: #111111;
            --dark2: #1b1b1b;
            --white: #ffffff;
            --light-blue: #eef6ff;
        }

        /* =========================================
           BACKGROUND GENERAL
        ========================================= */
        .bg-noir {
            background: linear-gradient(to bottom right, #f8f9fb, #eef5ff);
        }

        /* =========================================
           NAVBAR
        ========================================= */
        .bg-dark1 {
            background: linear-gradient(135deg, #111111, #1a1a1a);
            padding-top: 14px !important;
            padding-bottom: 14px !important;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            box-shadow: 0 6px 20px rgba(0,0,0,0.30);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .bg-dark1 .bg-warning {
            background: var(--primary) !important;
            color: black !important;
            font-weight: bold;
            transition: 0.3s;
        }

        .bg-dark1 .bg-warning:hover {
            transform: scale(1.03);
        }

        .bg-dark1 span {
            color: white !important;
        }

        .bg-dark1 i {
            color: white !important;
            cursor: pointer;
            transition: 0.35s;
        }

        .bg-dark1 i:hover {
            color: var(--primary) !important;
            transform: translateY(-2px) scale(1.10);
        }

        /* Position relative pour les badges */
        .position-relative {
            position: relative;
        }
        
        .cart-badge, .notif-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* =========================================
           SIDEBAR
        ========================================= */
        .bg-dark {
            background: linear-gradient(to bottom, #111111, #1b1b1b, #101010) !important;
            box-shadow: 5px 0 25px rgba(0,0,0,0.35);
            border-right: 1px solid rgba(255,255,255,0.04);
        }

        /* =========================================
           MENU SIDEBAR
        ========================================= */
        .menu-item {
            border-radius: 12px;
            margin-left: 8px;
            margin-right: 8px;
            padding-top: 8px;
            padding-bottom: 8px;
            transition: 0.35s;
            cursor: pointer;
        }

        .menu-item:hover {
            background: rgba(255,153,0,0.08);
            border-left: 4px solid var(--primary);
            transform: translateX(5px);
        }

        .menu-item:hover a,
        .menu-item:hover i,
        .menu-item:hover div {
            color: var(--primary) !important;
        }

        .menu-item a {
            transition: 0.3s;
            text-decoration: none;
            color: #aaa;
        }

        .menu-item i {
            transition: 0.3s;
            color: #aaa;
        }

        /* =========================================
           TITRE SECTION
        ========================================= */
        #text-1 {
            color: var(--primary) !important;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* =========================================
           SECTION FILTRES
        ========================================= */
        .filter-section {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        }
        
        .filter-section .form-control,
        .filter-section .form-select {
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 10px 15px;
        }
        
        .filter-section .form-control:focus,
        .filter-section .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255,153,0,0.1);
        }
        
        .btn-warning-custom {
            background: var(--primary);
            color: black;
            border: none;
            padding: 10px 25px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .btn-warning-custom:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .btn-outline-secondary-custom {
            background: transparent;
            border: 1px solid #ddd;
            color: #666;
            padding: 10px 25px;
            border-radius: 12px;
            transition: 0.3s;
        }
        
        .btn-outline-secondary-custom:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* =========================================
           CARDS HOTEL
        ========================================= */
        .dashboard-card {
            background: white;
            border-radius: 22px;
            overflow: hidden;
            border: none;
            transition: 0.45s ease;
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
            height: 100%;
        }

        .dashboard-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 18px 35px rgba(255,153,0,0.18);
        }

        .dashboard-card-elegant {
            background: linear-gradient(180deg, #ffffff 0%, #f9f4ed 100%);
            border: 1px solid rgba(255, 153, 0, 0.18);
            height: 100%;
        }

        .dashboard-card-elegant:hover {
            box-shadow: 0 24px 40px rgba(0, 0, 0, 0.14);
        }

        .card-img-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 22px 22px 0 0;
        }

        .card-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            background: rgba(255, 153, 0, 0.95);
            color: #fff;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.4px;
            z-index: 2;
        }

        .card-label {
            position: absolute;
            bottom: 16px;
            left: 16px;
            right: 16px;
            background: rgba(0, 0, 0, 0.55);
            color: #fff;
            padding: 8px 12px;
            border-radius: 14px;
            font-size: 0.75rem;
            line-height: 1.3;
            z-index: 2;
        }

        .card-price {
            color: var(--primary);
            font-weight: 700;
            font-size: 1rem;
        }

        .card-desc {
            color: #555;
            font-size: 0.85rem;
            line-height: 1.4;
        }

        .card-meta span {
            color: #666;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .dashboard-card-elegant .card-img-top {
            height: 200px;
            object-fit: cover;
            transition: 0.5s;
            width: 100%;
        }

        .dashboard-card:hover .card-img-top {
            transform: scale(1.05);
        }

        .card-body {
            padding: 18px !important;
            background: white;
        }

        .card-title {
            color: var(--primary) !important;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .card-text {
            color: #333;
            margin-bottom: 5px;
        }

        .text-muted {
            color: #666 !important;
            font-weight: 500;
        }
        
        /* Bouton réserver */
        .btn-reserver {
            background: var(--primary);
            color: black;
            border: none;
            padding: 8px 15px;
            border-radius: 12px;
            font-weight: 600;
            width: 100%;
            transition: 0.3s;
        }
        
        .btn-reserver:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        /* Contrôle quantité */
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f5f5f5;
            border-radius: 30px;
            padding: 3px;
        }
        
        .quantity-control input {
            width: 50px;
            text-align: center;
            border: none;
            background: transparent;
            font-weight: 600;
        }
        
        .quantity-control button {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: none;
            background: white;
            color: var(--primary);
            font-weight: bold;
            cursor: pointer;
        }

        /* =========================================
           HR
        ========================================= */
        hr {
            border: 1px solid rgba(255,153,0,0.35);
            margin: 30px 0;
        }

        /* =========================================
           SCROLLBAR
        ========================================= */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(var(--primary), var(--primary-dark));
            border-radius: 20px;
        }

        /* =========================================
           ANIMATION APPARITION
        ========================================= */
        .dashboard-card {
            animation: cardAppear 0.7s ease;
        }

        @keyframes cardAppear {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Panier flottant */
        .cart-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }
        
        .cart-float .btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--primary);
            color: black;
            font-size: 24px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
            border: none;
        }
        
        .cart-float .btn:hover {
            background: var(--primary-dark);
            transform: scale(1.05);
        }
        
        .hotel-header-card {
            background: linear-gradient(135deg, #f8f9fb, #fff);
            border-radius: 20px;
            margin-bottom: 25px;
            padding: 20px;
            border-left: 5px solid var(--primary);
        }
    </style>
</head>
<body>

<div class="container-fluid overflow-hidden bg-noir">
    <!-- NAV BAR -->
    <div class="row bg-dark1 text-light p-2">
        <div class="col-md-2">
            <span> <i class="fw-bold bg-warning text-dark mx-2 rounded-1 py-1 px-1 text-center">HC</i> Hôtel<span class="text-warning">Cam</span></span>
        </div>
        <div class="col-md-1">
            <i class="bi bi-list h4"></i>
        </div>
        <div class="col-md-7"></div>
        <div class="col-md-2 d-flex justify-content-end gap-3 align-items-center">
            <a href="mes-notifications.php" class="text-white position-relative" style="text-decoration: none;">
                <i class="bi bi-bell-fill h4"></i>
                <span class="cart-badge" id="notifCount" style="display: none;">0</span>
            </a>
            <a href="mon-panier.php" class="text-white position-relative" style="text-decoration: none;">
                <i class="bi bi-cart-fill h4"></i>
                <span class="cart-badge" id="cartCountHeader">0</span>
            </a>
            <i class="bi bi-person-circle h4"></i>
            <span class="small"><?php echo htmlspecialchars($user['prenom']); ?></span>
        </div>
    </div>
    
    <!-- CONTAINER PRINCIPAL -->
    <div class="row">
        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 px-0 bg-dark vh-100 text-white">
            <div class="row mt-5 text-center">
                <div class="col-md-4"></div>
                <div class="col-md-4">
                    <i class="fw-bold bg-warning text-dark mx-2 rounded-circle py-3 px-3 text-center">HC</i>
                </div>
                <div class="col-md-4"></div>
            </div>
            <div class="row mt-3 text-center">
                <div class="col-md-12">
                    <span class="h4">Hôtel<span class="text-warning">Cam</span></span>
                </div>
            </div>
            <div class="text-center mt-2">
                <small class="text-secondary"><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></small>
            </div>

            <div class="mt-4">
                <div class="menu-item d-flex align-items-center py-2 px-3">
                    <i class="bi bi-house-door-fill me-3"></i>
                    <a href="#" class="flex-grow-1" onclick="filterByType('all')">Accueil</a>
                </div>
                <div class="menu-item d-flex align-items-center py-2 px-3">
                    <i class="bi bi-door-open-fill me-3"></i>
                    <a href="#" class="flex-grow-1" onclick="filterByType('chambre')">Chambres</a>
                </div>
                <div class="menu-item d-flex align-items-center py-2 px-3">
                    <i class="bi bi-easel-fill me-3"></i>
                    <a href="#" class="flex-grow-1" onclick="filterByType('salle')">Salles</a>
                </div>
                <div class="menu-item d-flex align-items-center py-2 px-3">
                    <i class="bi bi-table me-3"></i>
                    <a href="#" class="flex-grow-1" onclick="filterByType('table')">Tables</a>
                </div>
                <div class="menu-item d-flex align-items-center py-2 px-3">
                    <i class="bi bi-calendar-check me-3"></i>
                    <a href="mes-reservations.php" class="flex-grow-1">Mes réservations</a>
                </div>
                <div class="menu-item d-flex align-items-center py-2 px-3">
                    <i class="bi bi-cart-fill me-3"></i>
                    <a href="mon-panier.php" class="flex-grow-1">Mon panier</a>
                </div>
                <div class="menu-item d-flex align-items-center py-2 px-3">
                    <i class="bi bi-bell-fill me-3"></i>
                    <a href="mes-notifications.php" class="flex-grow-1">Notifications</a>
                </div>
                <hr class="bg-secondary mx-3">
                <div class="menu-item d-flex align-items-center py-2 px-3">
                    <i class="bi bi-box-arrow-right me-3 text-danger"></i>
                    <a href="../../controlleurs/connexioncontrollers/LoginController.php?action=logout" 
                    class="flex-grow-1 text-danger">Déconnexion</a>
                </div>
            </div>
        </div>
        
        <!-- MAIN CONTENT -->
        <div class="col-md-9 col-lg-10 px-4 py-3">
            <!-- SECTION FILTRES -->
            <div class="filter-section">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">🔍 Rechercher</label>
                        <input type="text" id="searchInput" class="form-control" placeholder="Nom de l'hôtel ou ville...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">📋 Type d'espace</label>
                        <select id="typeFilter" class="form-select">
                            <option value="all">Tous</option>
                            <option value="chambre">🏠 Chambres</option>
                            <option value="salle">📊 Salles</option>
                            <option value="table">🍽️ Tables</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">📅 Arrivée</label>
                        <input type="date" id="dateArrive" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">📅 Départ</label>
                        <input type="date" id="dateDepart" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <button id="btnRechercher" class="btn btn-warning-custom w-100">
                            <i class="bi bi-search"></i> Rechercher
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- ZONE D'AFFICHAGE DES ESPACES -->
            <div id="espacesContainer">
                <div class="text-center py-5">
                    <div class="spinner-border text-warning" role="status"></div>
                    <p class="mt-3">Chargement des espaces disponibles...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PANIER FLOTTANT -->
<div class="cart-float">
    <a href="mon-panier.php" class="btn">
        <i class="bi bi-cart-fill"></i>
        <span class="cart-count" id="cartCountFloat" style="position: absolute; top: -5px; right: -5px; background: red; color: white; border-radius: 50%; width: 20px; height: 20px; font-size: 10px; display: flex; align-items: center; justify-content: center;">0</span>
    </a>
</div>

<script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>
<script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    let allChambres = [];
    let allSalles = [];
    let allTables = [];
    let currentFilterType = 'all';
    
    // Initialisation des dates
    let today = new Date();
    let tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1);
    let departure = new Date(today);
    departure.setDate(today.getDate() + 3);
    $('#dateArrive').val(tomorrow.toISOString().split('T')[0]);
    $('#dateDepart').val(departure.toISOString().split('T')[0]);
    
    // Mise à jour du compteur panier
    function updateCartCount() {
        $.ajax({
            url: '../../controlleurs/reservation/PanierControllers.php?action=get',
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.success && res.panier && res.panier.items) {
                    let count = Object.keys(res.panier.items).length;
                    $('#cartCountHeader, #cartCountFloat').text(count);
                }
            }
        });
    }
    
    // Chargement des espaces depuis l'API
    function loadEspaces() {
        $('#espacesContainer').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-warning" role="status"></div>
                <p class="mt-3">Chargement des espaces disponibles...</p>
            </div>
        `);
        
        $.ajax({
            url: '../../controlleurs/reservation/EspacesDisponiblesControllers.php?action=get',
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.success && res.data) {
                    // Séparer les données par type
                    allChambres = [];
                    allSalles = [];
                    allTables = [];
                    
                    for (let hotel of res.data) {
                        for (let espace of hotel.espaces) {
                            let espaceWithHotel = {
                                ...espace,
                                hotel_nom: hotel.hotel.nom_hotel,
                                hotel_ville: hotel.hotel.ville,
                                hotel_region: hotel.hotel.region,
                                hotel_etoile: hotel.hotel.nombre_etoile,
                                hotel_id: hotel.hotel.id_hotel
                            };
                            
                            if (espace.id_chambre) {
                                allChambres.push(espaceWithHotel);
                            } else if (espace.id_salle) {
                                allSalles.push(espaceWithHotel);
                            } else if (espace.id_table) {
                                allTables.push(espaceWithHotel);
                            }
                        }
                    }
                    
                    applyFilters();
                } else {
                    $('#espacesContainer').html('<div class="alert alert-warning text-center">Aucun espace disponible</div>');
                }
            },
            error: function() {
                $('#espacesContainer').html('<div class="alert alert-danger text-center">Erreur de chargement des données</div>');
            }
        });
    }
    
    // Filtrer par type
    window.filterByType = function(type) {
        currentFilterType = type;
        $('#typeFilter').val(type);
        applyFilters();
    };
    
    // Appliquer les filtres
    function applyFilters() {
        let search = $('#searchInput').val().toLowerCase();
        let type = $('#typeFilter').val();
        
        let chambresFiltrees = filterEspacesBySearch(allChambres, search);
        let sallesFiltrees = filterEspacesBySearch(allSalles, search);
        let tablesFiltrees = filterEspacesBySearch(allTables, search);
        
        displayEspacesByType(chambresFiltrees, sallesFiltrees, tablesFiltrees, type);
    }
    
    // Filtrer les espaces par recherche
    function filterEspacesBySearch(espaces, search) {
        if (search === '') return espaces;
        return espaces.filter(espace => 
            espace.hotel_nom.toLowerCase().includes(search) ||
            espace.hotel_ville.toLowerCase().includes(search)
        );
    }
    
    // Afficher les espaces par type (chambres d'abord, puis salles, puis tables)
    function displayEspacesByType(chambres, salles, tables, type) {
        let html = '';
        
        // Affichage des chambres
        if ((type === 'all' || type === 'chambre') && chambres.length > 0) {
            html += `
                <div class="row">
                    <div class="col-12">
                        <h2 id="text-1" class="mb-3"><i class="bi bi-door-open-fill me-2"></i>🏠 Chambres disponibles (${chambres.length})</h2>
                    </div>
                </div>
                <div class="row mb-5">
            `;
            for (let espace of chambres) {
                html += generateCardHTML(espace, 'chambre');
            }
            html += `</div>`;
        }
        
        // Affichage des salles
        if ((type === 'all' || type === 'salle') && salles.length > 0) {
            html += `
                <div class="row mt-3">
                    <div class="col-12">
                        <h2 id="text-1" class="mb-3"><i class="bi bi-easel-fill me-2"></i>📊 Salles disponibles (${salles.length})</h2>
                    </div>
                </div>
                <div class="row mb-5">
            `;
            for (let espace of salles) {
                html += generateCardHTML(espace, 'salle');
            }
            html += `</div>`;
        }
        
        // Affichage des tables
        if ((type === 'all' || type === 'table') && tables.length > 0) {
            html += `
                <div class="row mt-3">
                    <div class="col-12">
                        <h2 id="text-1" class="mb-3"><i class="bi bi-table me-2"></i>🍽️ Tables disponibles (${tables.length})</h2>
                    </div>
                </div>
                <div class="row mb-5">
            `;
            for (let espace of tables) {
                html += generateCardHTML(espace, 'table');
            }
            html += `</div>`;
        }
        
        if (html === '') {
            html = '<div class="alert alert-info text-center">Aucun espace ne correspond à vos critères</div>';
        }
        
        $('#espacesContainer').html(html);
        updateCartCount();
    }
    
    // Générer le HTML d'une carte
    function generateCardHTML(espace, type) {
        let titre = '';
        let badge = '';
        let label = '';
        let prix = 0;
        let description = '';
        let metaIcon = '';
        let metaText = '';
        let imageUrl = '../../assets/images/default-room.jpg';
        let etageInfo = '';
        let note = (4 + Math.random()).toFixed(1);
        
        if (type === 'chambre') {
            titre = `Chambre ${espace.chambre_numero}`;
            badge = '🏠 Chambre';
            label = 'Nuitée · Petit-déjeuner inclus';
            prix = espace.chambre_prix;
            description = `${espace.type_chambre || 'Chambre standard'} - Confort et élégance pour un séjour reposant.`;
            metaIcon = 'bi-door-open-fill';
            metaText = espace.type_chambre || 'Chambre';
            etageInfo = `${Math.floor(Math.random() * 5) + 1}ème étage · Chambre climatisée`;
            imageUrl = '../../assets/photo/chambre-1.jpg';
        } else if (type === 'salle') {
            titre = `Salle ${espace.salle_numero}`;
            badge = '📊 Salle';
            label = 'Journée · Équipement inclus';
            prix = espace.salle_prix;
            description = `${espace.type_salle || 'Salle de réunion'} - ${espace.categorie || 'Standard'} - Parfaite pour vos événements.`;
            metaIcon = 'bi-easel-fill';
            metaText = espace.type_salle || 'Salle';
            etageInfo = `Équipée vidéoprojecteur · Climatisée`;
            imageUrl = '../../assets/photo/salle.jpg';
        } else {
            titre = `Table n°${espace.numero_table}`;
            badge = '🍽️ Table';
            label = 'Service à table';
            prix = 5000;
            description = 'Table de restaurant - Ambiance chaleureuse pour vos repas en famille ou entre amis.';
            metaIcon = 'bi-table';
            metaText = 'Restaurant';
            etageInfo = `Espace restaurant · Service à table`;
            imageUrl = '../../assets/photo/table.jpg';
        }
        
        return `
            <div class="col-md-4 mb-4">
                <div class="card border-0 dashboard-card dashboard-card-elegant h-100">
                    <div class="card-img-wrapper">
                        <img src="${imageUrl}" class="card-img-top" alt="${titre}">
                        <span class="card-badge">${badge}</span>
                        <span class="card-label">${label}</span>
                    </div>
                    <div class="card-body px-3 py-2">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">${titre}</h6>
                            <span class="card-price">${prix.toLocaleString()} FCFA</span>
                        </div>
                        <p class="card-text small text-muted mb-1">${etageInfo}</p>
                        <p class="card-text card-desc">${description}</p>
                        <div class="card-meta d-flex justify-content-between mt-2">
                            <span><i class="fas fa-star text-warning"></i> ${note}</span>
                            <span><i class="${metaIcon}"></i> ${metaText}</span>
                            <span><i class="bi bi-building"></i> ${espace.hotel_nom}</span>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <input type="number" id="qte_${espace.id_espace}" class="form-control form-control-sm" style="width: 70px;" value="1" min="1" max="5">
                            <button class="btn-reserver" onclick="ajouterPanier(${espace.id_espace})">
                                <i class="bi bi-cart-plus"></i> Réserver
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }
    
    // Ajouter au panier
    window.ajouterPanier = function(idEspace) {
        let qte = $(`#qte_${idEspace}`).val();
        let dateArrive = $('#dateArrive').val();
        let dateDepart = $('#dateDepart').val();
        
        if (!dateArrive || !dateDepart) {
            alert('Veuillez sélectionner les dates de votre séjour');
            return;
        }
        
        $.ajax({
            url: '../../controlleurs/reservation/PanierControllers.php?action=ajouter',
            method: 'POST',
            data: {
                id_espace: idEspace,
                quantite: qte,
                date_arrive: dateArrive,
                date_depart: dateDepart
            },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    updateCartCount();
                } else {
                    alert(res.message || 'Erreur');
                }
            },
            error: function() {
                alert('Erreur lors de l\'ajout');
            }
        });
    };
    
    // Événements
    $('#btnRechercher').click(applyFilters);
    $('#searchInput, #typeFilter').on('keyup change', applyFilters);
    $('#btnReset').click(function() {
        $('#searchInput').val('');
        $('#typeFilter').val('all');
        currentFilterType = 'all';
        applyFilters();
    });
    
    // Chargement initial
    loadEspaces();
    updateCartCount();
    setInterval(updateCartCount, 5000);
});
</script>

</body>
</html>