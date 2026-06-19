<?php
// views/chambres/liste-chambres-disponibles.php
require_once '../../config/check_session.php';
require_once __DIR__ . '/../../controlleurs/package.php';

$chambreModel = new ChambreModels();
$chambres = $chambreModel->getAllAvailableChambresWithHotel();

$salleModel = new SalleModels();
$salles = $salleModel->getAllAvailableSallesWithHotel();

// Grouper par hôtel
$sallesParHotel = [];
foreach ($salles as $salle) {
    $sallesParHotel[$salle->nom_hotel][] = $salle;
}

$tableModel = new TableRestaurantModels();
$tables = $tableModel->getAllAvailableTablesWithHotel();

// Grouper par hôtel
$tablesParHotel = [];
foreach ($tables as $table) {
    $tablesParHotel[$table->nom_hotel][] = $table;
}
?>

<!-- SECTION CHAMBRES -->
<div class="row">
    <div class="col-md-1"></div>
    <div class="col-md-11 pl-0 text-warning h2 my-2" id="text-1">CHAMBRES</div>
</div>

<?php if ($chambres && count($chambres) > 0): ?>
    <div class="row mt-3 mb-3">
        <?php foreach ($chambres as $chambre): ?>
        <div class="col-md-1"></div>
        <div class="col-md-3 px-0 pr-1 mr-5">
            <div class="card border-0 dashboard-card dashboard-card-elegant">
                <div class="card-img-wrapper">
                    <img src="../../assets/photo/suite-2.jpg" class="card-img-top" alt="card-img-top">
                    <span class="card-badge">chambre <?php echo htmlspecialchars($chambre->numero); ?></span>
                    <span class="card-label"><?php echo htmlspecialchars($chambre->ville); ?></span>
                </div>
                <div class="card-body px-0 py-1">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-title mb-0">Hôtel <?php echo htmlspecialchars($chambre->nom_hotel); ?></h6>
                        <span class="card-price"><?php echo number_format($chambre->prix, 0, ',', ' '); ?> FCFA</span>
                    </div>
                    <p class="card-text small text-muted mb-1"><?php echo htmlspecialchars($chambre->type_chambre); ?></p>
                    
                    <!-- CORRIGÉ : lien vers le contrôleur avec action=form -->
                    <a href="../../controlleurs/reservationcontrollers/ReservationControllers.php?action=form&id=<?php echo $chambre->id_espace; ?>" 
                       class="btn btn-warning btn-sm w-100">
                        <i class="bi bi-cart-plus"></i> Réserver
                    </a>
                    
                    <div class="card-meta d-flex justify-content-between mt-3">
                        <span><i class="bi bi-star-fill text-warning"></i> <?php echo htmlspecialchars($chambre->nombre_etoile); ?></span>
                        <span><i class="bi bi-door-open-fill"></i> <?php echo htmlspecialchars($chambre->type_chambre); ?></span>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-warning">Aucune chambre disponible pour le moment.</div>
<?php endif; ?>

<!-- SECTION SALLES -->
<div class="row">
    <div class="col-md-1"></div>
    <div class="col-md-11 pl-0 text-warning h2 my-2" id="text-1">SALLES</div>
</div>

<?php if (count($sallesParHotel) > 0): ?>
    <div class="row mt-3 mb-3">
        <?php foreach ($sallesParHotel as $nomHotel => $sallesHotel): ?>
            <?php foreach ($sallesHotel as $salle): ?>  <!-- CORRIGÉ : variable $salle -->
            <div class="col-md-1"></div>
            <div class="col-md-3 px-0 pr-1 mr-5">
                <div class="card border-0 dashboard-card dashboard-card-elegant">
                    <div class="card-img-wrapper">
                        <img src="../../assets/photo/suite-2.jpg" class="card-img-top" alt="card-img-top">
                        <span class="card-badge">Salle <?php echo htmlspecialchars($salle->numero); ?></span>
                        <span class="card-label"><?php echo htmlspecialchars($salle->ville); ?></span>
                    </div>
                    <div class="card-body px-0 py-1">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Hôtel <?php echo htmlspecialchars($nomHotel); ?></h6>
                            <span class="card-price"><?php echo number_format($salle->prix, 0, ',', ' '); ?> FCFA</span>
                        </div>
                        <p class="card-text small text-muted mb-1"><?php echo htmlspecialchars($salle->categorie); ?></p>
                        
                        <!-- CORRIGÉ : lien vers le contrôleur -->
                        <a href="../../controlleurs/reservationcontrollers/ReservationControllers.php?action=form&id=<?php echo $salle->id_espace; ?>" 
                           class="btn btn-warning btn-sm w-100">
                            <i class="bi bi-cart-plus"></i> Réserver
                        </a>
                        
                        <div class="card-meta d-flex justify-content-between mt-3">
                            <span><i class="bi bi-star-fill text-warning"></i> <?php echo htmlspecialchars($salle->nombre_etoile); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-warning">Aucune salle disponible pour le moment.</div>
<?php endif; ?>

<!-- SECTION TABLES -->
<div class="row">
    <div class="col-md-1"></div>
    <div class="col-md-11 pl-0 text-warning h2 my-2" id="text-1">TABLES HÔTELS</div>
</div>

<?php if (count($tablesParHotel) > 0): ?>
    <div class="row mt-3 mb-3">
        <?php foreach ($tablesParHotel as $nomHotel => $tablesHotel): ?>
            <?php foreach ($tablesHotel as $table): ?>  <!-- CORRIGÉ : variable $table -->
            <div class="col-md-1"></div>
            <div class="col-md-3 px-0 pr-1 mr-5">
                <div class="card border-0 dashboard-card dashboard-card-elegant">
                    <div class="card-img-wrapper">
                        <img src="../../assets/photo/suite-2.jpg" class="card-img-top" alt="card-img-top">
                        <span class="card-badge">Table n°<?php echo htmlspecialchars($table->numero_table); ?></span>
                        <span class="card-label"><?php echo htmlspecialchars($table->ville); ?></span>
                    </div>
                    <div class="card-body px-0 py-1">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Hôtel <?php echo htmlspecialchars($table->nom_hotel); ?></h6>
                            <span class="card-price">5 000 FCFA</span>
                        </div>
                        
                        <!-- CORRIGÉ : lien vers le contrôleur -->
                        <a href="../../controlleurs/reservationcontrollers/ReservationControllers.php?action=form&id=<?php echo $table->id_espace; ?>" 
                           class="btn btn-warning btn-sm w-100">
                            <i class="bi bi-cart-plus"></i> Réserver
                        </a>
                        
                        <div class="card-meta d-flex justify-content-between mt-3">
                            <span><i class="bi bi-star-fill text-warning"></i> <?php echo htmlspecialchars($table->nombre_etoile); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-warning">Aucune table disponible pour le moment.</div>
<?php endif; ?>

<hr class="text-warning">