<?php
// views/client/accueil-client.php

// Correction des chemins d'inclusion
require_once __DIR__ . '/../../config/check_session.php';
require_once __DIR__ . '/../../controlleurs/package.php';  // CORRIGÉ : config/package.php au lieu de controlleurs/package.php

requireUserType('client');

$user = getCurrentUser();

// Debug - afficher le type d'utilisateur (à supprimer après test)
error_log("User type: " . ($_SESSION['user']['type'] ?? 'non défini'));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #ff9800; }
        * { font-family: 'Poppins', sans-serif; }
        body { background: #0d0d0d; }
        
        /* Navbar */
        .navbar-custom { background: #1a1a1a; border-bottom: 1px solid #2d2d2d; }
        
        /* Cards */
        .hotel-card {
            background: #1a1a1a;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 30px;
            border: 1px solid #2d2d2d;
            transition: transform 0.3s;
        }
        .hotel-card:hover { transform: translateY(-5px); }
        
        .space-card {
            background: #1e1e1e;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s;
            margin-bottom: 20px;
            border: 1px solid #2d2d2d;
        }
        .space-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255,152,0,0.15);
            border-color: var(--primary);
        }
        .card-img-top { height: 180px; object-fit: cover; width: 100%; }
        .card-badge {
            position: absolute; top: 10px; left: 10px;
            background: var(--primary); color: black;
            padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600;
        }
        .card-price { color: var(--primary); font-weight: 700; font-size: 18px; }
        .btn-reserver {
            background: var(--primary); color: black; border: none;
            padding: 8px; border-radius: 10px; font-weight: 600; width: 100%;
            transition: all 0.3s;
        }
        .btn-reserver:hover { background: #e68900; transform: translateY(-2px); }
        
        /* Filtres */
        .filter-section {
            background: #1a1a1a;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #2d2d2d;
        }
        
        /* Panier flottant */
        .cart-float {
            position: fixed; bottom: 30px; right: 30px; z-index: 1000;
        }
        .cart-float .btn {
            width: 60px; height: 60px; border-radius: 50%;
            background: var(--primary); color: black; font-size: 24px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }
        .cart-count {
            position: absolute; top: -5px; right: -5px;
            background: #ef4444; color: white; border-radius: 50%;
            width: 22px; height: 22px; font-size: 11px;
            display: flex; align-items: center; justify-content: center;
        }
        
        /* Sidebar */
        .sidebar {
            background: #1a1a1a; min-height: 100vh;
            border-right: 1px solid #2d2d2d;
        }
        .sidebar .nav-link {
            color: #aaa; padding: 12px 20px; border-radius: 10px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,152,0,0.15); color: var(--primary);
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 px-0 sidebar">
            <div class="text-center py-4 border-bottom border-secondary">
                <div class="bg-warning text-dark fw-bold rounded-circle d-flex justify-content-center align-items-center mx-auto mb-3" style="width: 55px; height: 55px;">HC</div>
                <h5 class="mb-0 text-white">Hôtel<span class="text-warning">Cam</span></h5>
                <small class="text-secondary"><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></small>
            </div>
            <nav class="nav flex-column px-3 mt-4">
                <a href="accueil-client.php" class="nav-link active mb-2"><i class="bi bi-house-door-fill me-2"></i> Accueil</a>
                <a href="mes-reservations.php" class="nav-link mb-2"><i class="bi bi-calendar-check me-2"></i> Mes réservations</a>
                <a href="mon-panier.php" class="nav-link mb-2"><i class="bi bi-cart-fill me-2"></i> Mon panier</a>
                <a href="mes-notifications.php" class="nav-link mb-2"><i class="bi bi-bell-fill me-2"></i> Notifications</a>
                <a href="mon-profil.php" class="nav-link mb-2"><i class="bi bi-person-circle me-2"></i> Mon profil</a>
                <hr class="bg-secondary my-3">
                <a href="../../controlleurs/connexioncontrollers/LoginController.php?action=logout" class="nav-link text-danger"><i class="bi bi-box-arrow-right me-2"></i> Déconnexion</a>
            </nav>
        </div>
        
        <!-- MAIN CONTENT -->
        <div class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-white">🏨 Espaces disponibles</h2>
                <div class="d-flex gap-2">
                    <a href="mon-panier.php" class="btn btn-outline-warning position-relative">
                        <i class="bi bi-cart-fill"></i> Panier
                        <span class="cart-count" id="cartCountHeader">0</span>
                    </a>
                </div>
            </div>
            
            <!-- SECTION FILTRES -->
            <div class="filter-section">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label text-secondary">Rechercher</label>
                        <input type="text" id="searchInput" class="form-control bg-dark text-white border-secondary" placeholder="Hôtel ou ville...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-secondary">Type d'espace</label>
                        <select id="typeFilter" class="form-select bg-dark text-white border-secondary">
                            <option value="all">Tous</option>
                            <option value="chambre">🏠 Chambres</option>
                            <option value="salle">📊 Salles</option>
                            <option value="table">🍽️ Tables</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-secondary">Date d'arrivée</label>
                        <input type="date" id="dateArrive" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-secondary">Date de départ</label>
                        <input type="date" id="dateDepart" class="form-control bg-dark text-white border-secondary">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <button id="btnRechercher" class="btn btn-warning me-2"><i class="bi bi-search"></i> Rechercher</button>
                        <button id="btnReset" class="btn btn-secondary"><i class="bi bi-arrow-repeat"></i> Réinitialiser</button>
                    </div>
                </div>
            </div>
            
            <!-- RÉSULTATS -->
            <div id="espacesContainer">
                <div class="text-center py-5">
                    <div class="spinner-border text-warning" role="status"></div>
                    <p class="text-white mt-3">Chargement des espaces...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PANIER FLOTTANT -->
<div class="cart-float">
    <a href="mon-panier.php" class="btn position-relative">
        <i class="bi bi-cart-fill"></i>
        <span class="cart-count" id="cartCountFloat">0</span>
    </a>
</div>

<script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>
<script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    let allData = [];
    
    // Dates par défaut
    let today = new Date();
    let tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1);
    let departure = new Date(today);
    departure.setDate(today.getDate() + 3);
    $('#dateArrive').val(tomorrow.toISOString().split('T')[0]);
    $('#dateDepart').val(departure.toISOString().split('T')[0]);
    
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
            },
            error: function() {
                console.log('Erreur lors du chargement du panier');
            }
        });
    }
    
    function loadEspaces() {
        console.log("Chargement des espaces...");
        $('#espacesContainer').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-warning" role="status"></div>
                <p class="text-white mt-3">Chargement des espaces...</p>
            </div>
        `);
        
        $.ajax({
            url: '../../controlleurs/reservation/EspacesDisponiblesControllers.php?action=get',
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                console.log("Réponse reçue:", res);
                if (res.success) {
                    if (res.data && res.data.length > 0) {
                        allData = res.data;
                        applyFilters();
                    } else {
                        $('#espacesContainer').html('<div class="alert alert-warning text-center">Aucun espace disponible pour le moment.</div>');
                    }
                } else {
                    $('#espacesContainer').html('<div class="alert alert-danger text-center">' + (res.message || 'Erreur lors du chargement') + '</div>');
                }
            },
            error: function(xhr, status, error) {
                console.error("Erreur AJAX:", status, error);
                console.log("Réponse brute:", xhr.responseText);
                $('#espacesContainer').html('<div class="alert alert-danger text-center">Erreur de connexion au serveur. Veuillez réessayer.</div>');
            }
        });
    }
    
    function applyFilters() {
        let search = $('#searchInput').val().toLowerCase();
        let type = $('#typeFilter').val();
        
        let filtered = [];
        for (let hotel of allData) {
            let espacesFiltres = hotel.espaces.filter(espace => {
                let typeOk = type === 'all' || 
                    (type === 'chambre' && espace.id_chambre) ||
                    (type === 'salle' && espace.id_salle) ||
                    (type === 'table' && espace.id_table);
                let searchOk = search === '' || 
                    (hotel.hotel.nom_hotel && hotel.hotel.nom_hotel.toLowerCase().includes(search)) ||
                    (hotel.hotel.ville && hotel.hotel.ville.toLowerCase().includes(search));
                return typeOk && searchOk;
            });
            if (espacesFiltres.length > 0) {
                filtered.push({ hotel: hotel.hotel, espaces: espacesFiltres });
            }
        }
        displayEspaces(filtered);
    }
    
    function displayEspaces(data) {
        if (data.length === 0) {
            $('#espacesContainer').html('<div class="alert alert-info text-center">Aucun résultat ne correspond à vos critères.</div>');
            return;
        }
        
        let html = '';
        for (let hotel of data) {
            html += `
                <div class="hotel-card">
                    <div class="card-header bg-secondary bg-opacity-25 p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-0 text-white"><i class="bi bi-building text-warning me-2"></i>${escapeHtml(hotel.hotel.nom_hotel)}</h4>
                                <small class="text-secondary">${escapeHtml(hotel.hotel.ville)}, ${escapeHtml(hotel.hotel.region)} | ${hotel.hotel.nombre_chambre || 0} chambres</small>
                            </div>
                            <span class="badge bg-primary">${hotel.espaces.length} espace(s)</span>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <div class="row">
            `;
            
            for (let espace of hotel.espaces) {
                let type = espace.id_chambre ? 'chambre' : (espace.id_salle ? 'salle' : 'table');
                let titre = '';
                let prix = 0;
                let details = '';
                let badge = '';
                
                if (espace.id_chambre) {
                    titre = `Chambre ${espace.chambre_numero}`;
                    prix = espace.chambre_prix || 0;
                    details = espace.type_chambre || 'Chambre standard';
                    badge = '🏠 Chambre';
                } else if (espace.id_salle) {
                    titre = `Salle ${espace.salle_numero}`;
                    prix = espace.salle_prix || 0;
                    details = `${espace.type_salle || 'Salle'} - ${espace.categorie || 'Standard'}`;
                    badge = '📊 Salle';
                } else if (espace.id_table) {
                    titre = `Table n°${espace.numero_table}`;
                    prix = 5000;
                    details = 'Table de restaurant';
                    badge = '🍽️ Table';
                }
                
                html += `
                    <div class="col-md-4 mb-4">
                        <div class="space-card h-100">
                            <div class="position-relative">
                                <img src="../../assets/images/default-room.jpg" class="card-img-top" alt="${titre}">
                                <span class="card-badge">${badge}</span>
                            </div>
                            <div class="p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="text-white mb-0">${escapeHtml(titre)}</h6>
                                    <span class="card-price">${prix.toLocaleString()} FCFA</span>
                                </div>
                                <p class="text-secondary small mb-2">${escapeHtml(details)}</p>
                                <div class="d-flex gap-2 mt-2">
                                    <input type="number" id="qte_${espace.id_espace}" class="form-control form-control-sm bg-dark text-white border-secondary" style="width: 70px;" value="1" min="1" max="5">
                                    <button class="btn-reserver" onclick="ajouterPanier(${espace.id_espace})"><i class="bi bi-cart-plus"></i> Réserver</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }
            html += `</div></div></div>`;
        }
        $('#espacesContainer').html(html);
        updateCartCount();
    }
    
    // Fonction pour échapper les caractères HTML
    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }
    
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
                    alert(res.message || 'Erreur lors de l\'ajout');
                }
            },
            error: function() {
                alert('Erreur lors de l\'ajout au panier');
            }
        });
    };
    
    $('#btnRechercher').click(applyFilters);
    $('#searchInput, #typeFilter').on('keyup change', applyFilters);
    $('#btnReset').click(function() {
        $('#searchInput').val('');
        $('#typeFilter').val('all');
        applyFilters();
    });
    
    loadEspaces();
    updateCartCount();
    setInterval(updateCartCount, 5000);
});
</script>

</body>
</html>