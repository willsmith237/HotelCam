<?php
require_once __DIR__ . "/../models/entites/ClientModels.php";
require_once __DIR__ . "/../models/entites/HotelModels.php";
require_once __DIR__ . "/../models/entites/AdminHotelModels.php";
require_once __DIR__ . "/../models/entites/EmployerModels.php";
require_once __DIR__ . "/../models/entites/AbonnementModels.php";
require_once __DIR__ . "/../models/entites/EspaceModels.php";
require_once __DIR__ . "/../models/entites/ChambreModels.php";
require_once __DIR__ . "/../models/entites/SalleModels.php";
require_once __DIR__ . "/../models/entites/TableRestaurantModels.php";
require_once __DIR__ . "/../models/entites/ReservationModels.php";
require_once __DIR__ . "/../models/entites/MenuModels.php";
require_once __DIR__ . "/../models/entites/PlatBoissonModels.php";
require_once __DIR__ . "/../models/entites/CommandeModels.php";
require_once __DIR__ . "/../models/entites/PaiementModels.php";
require_once __DIR__ . "/../models/entites/NotificationModels.php";
require_once __DIR__ . "/../models/entites/LigneReservationModels.php";
require_once __DIR__ . '/../models/entites/SuperAdminModels.php';

// Instanciation
$superAdminModel = new SuperAdminModels();

$clientmodels = new ClientModels();
$hotelmodels = new HotelModels();
$adminhotelmodels = new AdminHotelModels();
$employermodels = new EmployerModels();
$abonnementmodels = new AbonnementModels();
$espacemodels = new EspaceModels();
$chambremodels = new ChambreModels();
$sallemodels = new SalleModels();
$ligneModel = new LigneReservationModels();
$tablerestaurantmodels = new TableRestaurantModels();
$reservationmodels = new ReservationModels();
$menumodels = new MenuModels();
$platboissonmodels = new PlatBoissonModels();
$commandemodels = new CommandeModels();
$paiementmodels = new PaiementModels();
$notificationsmodels = new NotificationModels();

?>
