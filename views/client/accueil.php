<?php
// views/client/accueil.php
require_once '../../config/check_session.php';
requireUserType('client');

$user = getCurrentUser();
$id_hotel = $user['id_hotel'] ?? 0;

// Récupérer les hôtels (pour les clients, on affiche tous les hôtels)
$hotelModel = new HotelModels();
$hotels = $hotelModel->findAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <style>
        body { background: #0d0d0d; }
        .navbar-custom { background: #1a1a1a; border-bottom: 1px solid #2d2d2d; }
        .dashboard-card-elegant {
            background: #1a1a1a;
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .dashboard-card-elegant:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255,152,0,0.2);
        }
        .card-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 200px;
        }
        .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        .dashboard-card-elegant:hover .card-img-top {
            transform: scale(1.05);
        }
        .card-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #ff9800;
            color: black;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .card-label {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 11px;
        }
        .card-price {
            color: #ff9800;
            font-weight: bold;
            font-size: 18px;
        }
        .card-title {
            color: white;
            font-weight: 600;
        }
        .card-text {
            color: #aaa;
            font-size: 13px;
        }
        .card-desc {
            font-size: 12px;
            line-height: 1.4;
        }
        .btn-reserver {
            background: #ff9800;
            color: black;
            border: none;
            padding: 8px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-reserver:hover {
            background: #e68900;
            transform: translateY(-2px);
        }
        .panier-badge {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }
        .panier-badge .btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            font-size: 24px;
            background: #ff9800;
            color: black;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }
        .panier-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: red;
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .notification-badge {
            position: relative;
        }
        .notification-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: red;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-custom navbar-dark px-4 py-3">
    <div class="container-fluid">
        <a class="navbar-brand" href="accueil.php">
            <span class="bg-warning text-dark px-2 py-1 rounded me-2">HC</span>
            Hôtel<span class="text-warning">Cam</span>
        </a>
        <div class="d-flex align-items-center gap-3">
            <a href="notifications.php" class="text-white position-relative">
                <i class="bi bi-bell-fill h5"></i>
                <span class="notification-count" id="notifCount">0</span>
            </a>
            <a href="panier.php" class="text-white position-relative">
                <i class="bi bi-cart-fill h5"></i>
                <span class="panier-count" id="panierCount">0</span>
            </a>
            <span class="text-white">
                <i class="bi bi-person-circle me-1"></i>
                <?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?>
            </span>
            <a href="../../controlleurs/connexioncontrollers/LoginController.php?action=logout" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <!-- Sélecteur de dates -->
    <div class="card bg-dark text-white mb-4 border-secondary">
        <div class="card-body">
            <h5 class="card-title mb-3">
                <i class="bi bi-calendar-date text-warning"></i> 
                Sélectionnez vos dates de séjour
            </h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label text-secondary">Date d'arrivée</label>
                    <input type="date" id="date_arrive" class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-secondary">Date de départ</label>
                    <input type="date" id="date_depart" class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-warning w-100" id="btnRechercher">
                        <i class="bi bi-search"></i> Rechercher
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Hôtels et espaces disponibles -->
    <div id="hotelsContainer">
        <div class="text-center py-5">
            <div class="spinner-border text-warning" role="status"></div>
            <p class="text-white mt-3">Chargement des espaces disponibles...</p>
        </div>
    </div>
</div>

<!-- Bouton Panier flottant -->
<div class="panier-badge">
    <a href="panier.php" class="btn">
        <i class="bi bi-cart-fill"></i>
        <span class="panier-count" id="panierCountFloat">0</span>
    </a>
</div>

<script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>
<script src="../../tools/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // Définir les dates par défaut
    let today = new Date();
    let tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1);
    let departure = new Date(today);
    departure.setDate(today.getDate() + 3);
    
    $('#date_arrive').val(tomorrow.toISOString().split('T')[0]);
    $('#date_depart').val(departure.toISOString().split('T')[0]);
    
    // Mettre à jour le compteur du panier
    function updatePanierCount() {
        $.ajax({
            url: '../../controlleurs/reservation/PanierControllers.php?action=get',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success && response.panier.items) {
                    let count = Object.keys(response.panier.items).length;
                    $('#panierCount, #panierCountFloat').text(count);
                }
            }
        });
    }
    
    // Mettre à jour les notifications
    function updateNotifCount() {
        $.ajax({
            url: '../../controlleurs/client/NotificationControllers.php?action=count',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#notifCount').text(response.count > 0 ? response.count : '');
                }
            }
        });
    }
    
    // Charger les espaces
    function loadEspaces() {
        let date_arrive = $('#date_arrive').val();
        let date_depart = $('#date_depart').val();
        
        $.ajax({
            url: '../../controlleurs/reservation/EspacesDisponiblesControllers.php?action=get',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data.length > 0) {
                    displayHotels(response.data, date_arrive, date_depart);
                } else {
                    $('#hotelsContainer').html(`
                        <div class="alert alert-warning text-center">
                            <i class="bi bi-info-circle"></i> Aucun espace disponible pour les dates sélectionnées.
                        </div>
                    `);
                }
            },
            error: function() {
                $('#hotelsContainer').html(`
                    <div class="alert alert-danger text-center">
                        Erreur lors du chargement des espaces.
                    </div>
                `);
            }
        });
    }
    
    // Afficher les hôtels et leurs espaces
    function displayHotels(data, date_arrive, date_depart) {
        let html = '';
        
        data.forEach(hotelData => {
            let hotel = hotelData.hotel;
            let espaces = hotelData.espaces;
            
            html += `
                <div class="card bg-dark text-white mb-5 border-secondary">
                    <div class="card-header bg-secondary bg-opacity-25">
                        <h3 class="mb-0">
                            <i class="bi bi-building text-warning"></i> 
                            ${hotel.nom_hotel}
                            <span class="badge bg-warning text-dark ms-2">${'★'.repeat(parseInt(hotel.nombre_etoile) || 0)}</span>
                        </h3>
                        <small class="text-secondary">${hotel.ville}, ${hotel.region} | ${hotel.nombre_chambre} chambres</small>
                        <p class="mt-2 small">${hotel.descriptions || 'Découvrez notre hôtel et profitez d\'un séjour exceptionnel.'}</p>
                    </div>
                    <div class="card-body">
                        <div class="row">
            `;
            
            espaces.forEach(espace => {
                let type = '';
                let titre = '';
                let description = '';
                let prix = 0;
                let imageUrl = '../../assets/images/default-room.jpg';
                let metaIcon = '';
                let metaText = '';
                
                if (espace.id_chambre) {
                    type = 'chambre';
                    titre = `Chambre ${espace.chambre_numero}`;
                    description = `${espace.type_chambre} - Confort et élégance pour un séjour reposant.`;
                    prix = espace.chambre_prix;
                    metaIcon = 'bi-door-open-fill';
                    metaText = `${espace.type_chambre}`;
                } else if (espace.id_salle) {
                    type = 'salle';
                    titre = `Salle ${espace.salle_numero}`;
                    description = `${espace.type_salle} - ${espace.categorie} - Parfaite pour vos événements.`;
                    prix = espace.salle_prix;
                    metaIcon = 'bi-easel-fill';
                    metaText = `${espace.type_salle}`;
                } else if (espace.id_table) {
                    type = 'table';
                    titre = `Table n°${espace.numero_table}`;
                    description = `Table de restaurant - Ambiance chaleureuse pour vos repas.`;
                    prix = 5000;
                    metaIcon = 'bi-table';
                    metaText = 'Table restaurant';
                }
                
                html += `
                    <div class="col-md-4 mb-4">
                        <div class="dashboard-card-elegant">
                            <div class="card-img-wrapper">
                                <img src="${imageUrl}" class="card-img-top" alt="${titre}">
                                <span class="card-badge">${type === 'chambre' ? 'Chambre' : (type === 'salle' ? 'Salle' : 'Table')}</span>
                                <span class="card-label">${type === 'chambre' ? 'Nuitée' : (type === 'salle' ? 'Journée' : 'Service')}</span>
                            </div>
                            <div class="card-body px-3 py-2">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="card-title mb-0">${titre}</h6>
                                    <span class="card-price">${prix.toLocaleString()} FCFA</span>
                                </div>
                                <p class="card-text mb-1">${description.substring(0, 80)}...</p>
                                <div class="card-meta d-flex justify-content-between mt-2">
                                    <span><i class="bi bi-star-fill text-warning"></i> 4,8</span>
                                    <span><i class="${metaIcon}"></i> ${metaText}</span>
                                </div>
                                <div class="mt-3">
                                    <label class="form-label small text-secondary">Quantité</label>
                                    <input type="number" id="qte_${espace.id_espace}" class="form-control form-control-sm bg-dark text-white border-secondary mb-2" value="1" min="1" max="5">
                                    <button class="btn-reserver" onclick="ajouterAuPanier(${espace.id_espace}, '${type}', ${prix})">
                                        <i class="bi bi-cart-plus"></i> Réserver maintenant
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            html += `
                        </div>
                    </div>
                </div>
            `;
        });
        
        $('#hotelsContainer').html(html);
        updatePanierCount();
    }
    
    // Ajouter au panier
    window.ajouterAuPanier = function(idEspace, type, prix) {
        let date_arrive = $('#date_arrive').val();
        let date_depart = $('#date_depart').val();
        let quantite = $(`#qte_${idEspace}`).val();
        
        if (!date_arrive || !date_depart) {
            alert('Veuillez sélectionner les dates');
            return;
        }
        
        $.ajax({
            url: '../../controlleurs/reservation/PanierControllers.php?action=ajouter',
            method: 'POST',
            data: {
                id_espace: idEspace,
                date_arrive: date_arrive,
                date_depart: date_depart,
                quantite: quantite
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    updatePanierCount();
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Erreur lors de l\'ajout au panier');
            }
        });
    };
    
    $('#btnRechercher').click(function() {
        loadEspaces();
    });
    
    // Charger initial
    loadEspaces();
    updatePanierCount();
    updateNotifCount();
    
    // Rafraîchir périodiquement
    setInterval(updatePanierCount, 5000);
    setInterval(updateNotifCount, 10000);
});
</script>

</body>
</html>