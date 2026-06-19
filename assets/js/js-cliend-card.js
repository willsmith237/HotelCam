/**
 * Récupère tous les espaces disponibles (chambres, salles, tables)
 * et les affiche dans des cards dynamiques
 */
function loadAndDisplayAllSpaces() {
    
    // Afficher un indicateur de chargement
    $('#espacesContainer').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-warning" role="status" style="width: 50px; height: 50px;">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="text-white mt-3">Chargement des espaces disponibles...</p>
        </div>
    `);
    
    // Appel API pour récupérer tous les espaces
    $.ajax({
        url: '../../controlleurs/reservation/EspacesDisponiblesControllers.php?action=get',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data && response.data.length > 0) {
                // Afficher les espaces dans les cards
                displaySpacesInCards(response.data);
            } else {
                $('#espacesContainer').html(`
                    <div class="alert alert-warning text-center py-5">
                        <i class="bi bi-inbox fs-1"></i>
                        <p class="mt-3 mb-0">Aucun espace disponible pour le moment.</p>
                        <small class="text-secondary">Veuillez revenir plus tard</small>
                    </div>
                `);
            }
        },
        error: function(xhr, status, error) {
            console.error('Erreur:', error);
            $('#espacesContainer').html(`
                <div class="alert alert-danger text-center py-5">
                    <i class="bi bi-exclamation-triangle-fill fs-1"></i>
                    <p class="mt-3 mb-0">Erreur lors du chargement des espaces.</p>
                    <button class="btn btn-outline-danger mt-3" onclick="loadAndDisplayAllSpaces()">
                        <i class="bi bi-arrow-repeat"></i> Réessayer
                    </button>
                </div>
            `);
        }
    });
}

/**
 * Affiche les espaces dans des cards stylisées
 * @param {Array} hotelsData - Données des hôtels avec leurs espaces
 */
function displaySpacesInCards(hotelsData) {
    let html = '';
    
    for (let hotel of hotelsData) {
        let hotelInfo = hotel.hotel;
        let espaces = hotel.espaces;
        
        // En-tête de l'hôtel
        html += `
            <div class="hotel-section mb-5">
                <div class="hotel-header mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="text-white mb-1">
                                <i class="bi bi-building-fill text-warning me-2"></i>
                                ${escapeHtml(hotelInfo.nom_hotel)}
                            </h3>
                            <div class="d-flex align-items-center gap-3 mt-1">
                                <span class="text-secondary">
                                    <i class="bi bi-geo-alt-fill"></i> ${escapeHtml(hotelInfo.ville)}, ${escapeHtml(hotelInfo.region)}
                                </span>
                                <span class="text-secondary">
                                    <i class="bi bi-star-fill text-warning"></i> ${hotelInfo.nombre_etoile || 'Non classé'}
                                </span>
                                <span class="text-secondary">
                                    <i class="bi bi-door-open"></i> ${hotelInfo.nombre_chambre || 0} chambres
                                </span>
                            </div>
                        </div>
                        <div class="hotel-rating">
                            ${generateStarRating(4.5)}
                        </div>
                    </div>
                    ${hotelInfo.descriptions ? `<p class="text-secondary mt-2 mb-0 small">${escapeHtml(hotelInfo.descriptions.substring(0, 150))}...</p>` : ''}
                </div>
                <div class="row" id="hotel-${hotelInfo.id_hotel}">
        `;
        
        // Cards pour chaque espace
        for (let espace of espaces) {
            html += generateSpaceCard(espace, hotelInfo);
        }
        
        html += `
                </div>
            </div>
        `;
    }
    
    $('#espacesContainer').html(html);
}

/**
 * Génère une card pour un espace (chambre, salle ou table)
 * @param {Object} espace - Les données de l'espace
 * @param {Object} hotel - Les données de l'hôtel
 * @returns {string} HTML de la card
 */
function generateSpaceCard(espace, hotel) {
    let type = '';
    let titre = '';
    let badgeText = '';
    let badgeColor = '';
    let icon = '';
    let prix = 0;
    let description = '';
    let metaInfo = '';
    let specificDetails = '';
    let imageUrl = '../../assets/images/default-room.jpg';
    
    // Déterminer le type d'espace
    if (espace.id_chambre) {
        type = 'chambre';
        titre = `Chambre ${espace.chambre_numero}`;
        badgeText = '🏠 Chambre';
        badgeColor = 'bg-primary';
        icon = 'bi-door-open-fill';
        prix = espace.chambre_prix;
        description = `${espace.type_chambre} - Confort et élégance pour un séjour reposant.`;
        specificDetails = `
            <div class="space-details">
                <small class="text-secondary"><i class="bi bi-arrows-angle-expand"></i> ${getChambreSize(espace.type_chambre)}</small>
                <small class="text-secondary"><i class="bi bi-people-fill"></i> ${getChambreCapacity(espace.type_chambre)} personnes</small>
                <small class="text-secondary"><i class="bi bi-wifi"></i> WiFi gratuit</small>
            </div>
        `;
        imageUrl = espace.images ? `../../assets/images/chambres/${espace.images}` : '../../assets/images/default-chambre.jpg';
        
    } else if (espace.id_salle) {
        type = 'salle';
        titre = `Salle ${espace.salle_numero}`;
        badgeText = '📊 Salle';
        badgeColor = 'bg-success';
        icon = 'bi-easel-fill';
        prix = espace.salle_prix;
        description = `${espace.type_salle} - ${espace.categorie} - Parfaite pour vos événements.`;
        specificDetails = `
            <div class="space-details">
                <small class="text-secondary"><i class="bi bi-people-fill"></i> Capacité: ${getSalleCapacite(espace.categorie)}</small>
                <small class="text-secondary"><i class="bi bi-tv-fill"></i> Vidéoprojecteur</small>
                <small class="text-secondary"><i class="bi bi-wind"></i> Climatisée</small>
            </div>
        `;
        imageUrl = espace.images ? `../../assets/images/salles/${espace.images}` : '../../assets/images/default-salle.jpg';
        
    } else if (espace.id_table) {
        type = 'table';
        titre = `Table n°${espace.numero_table}`;
        badgeText = '🍽️ Table';
        badgeColor = 'bg-info';
        icon = 'bi-table';
        prix = 5000;
        description = 'Table de restaurant - Ambiance chaleureuse pour vos repas.';
        specificDetails = `
            <div class="space-details">
                <small class="text-secondary"><i class="bi bi-people-fill"></i> 2-6 personnes</small>
                <small class="text-secondary"><i class="bi bi-cup-straw"></i> Service à table</small>
                <small class="text-secondary"><i class="bi bi-music-note"></i> Ambiance musicale</small>
            </div>
        `;
        imageUrl = espace.images ? `../../assets/images/tables/${espace.images}` : '../../assets/images/default-table.jpg';
    }
    
    // Générer la card
    return `
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="space-card" data-type="${type}" data-id="${espace.id_espace}" data-prix="${prix}">
                <div class="card-img-wrapper">
                    <img src="${imageUrl}" class="card-img-top" alt="${titre}" onerror="this.src='../../assets/images/default.jpg'">
                    <div class="card-badge ${badgeColor}">${badgeText}</div>
                    <div class="card-label ${type === 'chambre' ? 'bg-primary' : (type === 'salle' ? 'bg-success' : 'bg-info')}">
                        ${type === 'chambre' ? '📍 Nuitée' : (type === 'salle' ? '📅 Journée' : '🍽️ Service')}
                    </div>
                    ${prix ? `<div class="card-price-badge">${prix.toLocaleString()} FCFA</div>` : ''}
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="card-title mb-0">${titre}</h6>
                            <small class="text-secondary">${hotel.nom_hotel}</small>
                        </div>
                        <span class="space-price">${prix.toLocaleString()} <small>FCFA</small></span>
                    </div>
                    
                    <p class="card-text card-desc">${description}</p>
                    
                    ${specificDetails}
                    
                    <div class="card-meta d-flex justify-content-between mt-3">
                        <div class="rating">
                            ${generateStarRating(4.5)}
                            <small class="text-secondary ms-1">(4.5)</small>
                        </div>
                        <div class="space-type">
                            <i class="${icon} text-warning"></i>
                            <span class="text-secondary small">${type === 'chambre' ? 'Chambre' : (type === 'salle' ? 'Salle' : 'Table')}</span>
                        </div>
                    </div>
                    
                    <div class="reservation-controls mt-3">
                        <div class="row g-2">
                            <div class="col-5">
                                <input type="number" id="qte_${espace.id_espace}" 
                                       class="form-control form-control-sm bg-dark text-white border-secondary text-center" 
                                       value="1" min="1" max="5">
                            </div>
                            <div class="col-7">
                                <button class="btn-reserver w-100" onclick="ajouterAuPanier(${espace.id_espace}, '${type}', ${prix})">
                                    <i class="bi bi-cart-plus"></i> Réserver
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

/**
 * Génère les étoiles de notation
 * @param {number} rating - Note sur 5
 * @returns {string} HTML des étoiles
 */
function generateStarRating(rating) {
    let stars = '';
    let fullStars = Math.floor(rating);
    let hasHalfStar = rating % 1 >= 0.5;
    
    for (let i = 0; i < fullStars; i++) {
        stars += '<i class="bi bi-star-fill text-warning"></i>';
    }
    if (hasHalfStar) {
        stars += '<i class="bi bi-star-half text-warning"></i>';
    }
    for (let i = stars.length; i < 5; i++) {
        stars += '<i class="bi bi-star text-secondary"></i>';
    }
    return stars;
}

/**
 * Échappe les caractères HTML
 * @param {string} str - Chaîne à échapper
 * @returns {string} Chaîne échappée
 */
function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

/**
 * Retourne la taille de la chambre selon son type
 */
function getChambreSize(type) {
    const sizes = {
        'simple': '15 m²',
        'double': '20 m²',
        'twin': '22 m²',
        'suite': '35 m²',
        'familiale': '45 m²'
    };
    return sizes[type] || '20 m²';
}

/**
 * Retourne la capacité de la chambre selon son type
 */
function getChambreCapacity(type) {
    const capacities = {
        'simple': '1',
        'double': '2',
        'twin': '2',
        'suite': '3',
        'familiale': '4-6'
    };
    return capacities[type] || '2';
}

/**
 * Retourne la capacité de la salle selon sa catégorie
 */
function getSalleCapacite(categorie) {
    const capacites = {
        'petite': '1-20 pers.',
        'moyenne': '21-50 pers.',
        'grande': '51-100 pers.',
        'prestige': '100+ pers.'
    };
    return capacites[categorie] || '20-50 pers.';
}

/**
 * Fonction d'ajout au panier (à adapter selon votre logique)
 */
function ajouterAuPanier(idEspace, type, prix) {
    let date_arrive = $('#date_arrive').val();
    let date_depart = $('#date_depart').val();
    let quantite = $(`#qte_${idEspace}`).val();
    
    if (!date_arrive || !date_depart) {
        alert('Veuillez sélectionner les dates de votre séjour');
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
                showNotification('success', response.message);
                updateCartCount();
            } else {
                showNotification('error', response.message);
            }
        },
        error: function() {
            showNotification('error', 'Erreur lors de l\'ajout au panier');
        }
    });
}

/**
 * Affiche une notification temporaire
 */
function showNotification(type, message) {
    let alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    let icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
    
    let notification = $(`
        <div class="alert ${alertClass} alert-dismissible fade show position-fixed top-0 end-0 m-3" style="z-index: 9999; min-width: 300px;" role="alert">
            <i class="bi ${icon} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);
    
    $('body').append(notification);
    setTimeout(() => notification.alert('close'), 3000);
}

/**
 * Met à jour le compteur du panier
 */
function updateCartCount() {
    $.ajax({
        url: '../../controlleurs/reservation/PanierControllers.php?action=get',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.panier && response.panier.items) {
                let count = Object.keys(response.panier.items).length;
                $('.cart-count').text(count);
            }
        }
    });
}

/**
 * Initialise la page avec les dates par défaut
 */
function initDates() {
    let today = new Date();
    let tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1);
    let departure = new Date(today);
    departure.setDate(today.getDate() + 3);
    
    $('#date_arrive').val(tomorrow.toISOString().split('T')[0]);
    $('#date_depart').val(departure.toISOString().split('T')[0]);
}

// Styles CSS pour les cards
const spaceCardStyles = `
<style>
.space-card {
    background: #1a1a1a;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid #2d2d2d;
    height: 100%;
}

.space-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(255,152,0,0.15);
    border-color: #ff9800;
}

.card-img-wrapper {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.card-img-top {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.space-card:hover .card-img-top {
    transform: scale(1.05);
}

.card-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    color: white;
}

.card-label {
    position: absolute;
    bottom: 12px;
    left: 12px;
    padding: 4px 10px;
    border-radius: 15px;
    font-size: 10px;
    font-weight: 500;
    color: white;
    background: rgba(0,0,0,0.7);
}

.card-price-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(0,0,0,0.7);
    color: #ff9800;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.space-price {
    color: #ff9800;
    font-weight: bold;
    font-size: 18px;
}

.space-price small {
    font-size: 10px;
    font-weight: normal;
}

.card-title {
    color: white;
    font-weight: 600;
    margin-bottom: 2px;
}

.card-desc {
    color: #aaa;
    font-size: 12px;
    line-height: 1.4;
    margin: 8px 0;
}

.space-details {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin: 10px 0;
    padding: 8px 0;
    border-top: 1px solid #2d2d2d;
    border-bottom: 1px solid #2d2d2d;
}

.space-details small {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.btn-reserver {
    background: #ff9800;
    color: black;
    border: none;
    padding: 8px;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-reserver:hover {
    background: #e68900;
    transform: translateY(-2px);
}

.hotel-section {
    margin-bottom: 40px;
}

.hotel-header {
    border-left: 4px solid #ff9800;
    padding-left: 15px;
}

@media (max-width: 768px) {
    .card-img-wrapper {
        height: 180px;
    }
}
</style>
`;

// Ajouter les styles au document
$('head').append(spaceCardStyles);

// Initialisation au chargement de la page
$(document).ready(function() {
    initDates();
    loadAndDisplayAllSpaces();
    updateCartCount();
    
    // Rafraîchir le compteur du panier toutes les 5 secondes
    setInterval(updateCartCount, 5000);
});