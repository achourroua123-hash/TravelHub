<?php
require_once "controllers/DatabaseController.php";
$DatabaseController = new DatabaseController();
$db = $DatabaseController->getConnectionDB();

require_once "controllers/CompteController.php";
$CompteController = new CompteController($db);

require_once "controllers/HotelController.php";
$HotelController = new HotelController($db);

require_once "controllers/ChambreController.php";
$ChambreController = new ChambreController($db);

require_once "controllers/LogementController.php";
$LogementController = new LogementController($db);

require_once "controllers/VolController.php";
$VolController = new VolController($db);

require_once "controllers/VoitureController.php";
$VoitureController = new VoitureController($db);

require_once "controllers/AvionController.php";
$AvionController = new AvionController($db);

require_once "controllers/TourController.php";
$TourController = new TourController($db);

require_once "controllers/ReservationController.php";
$ReservationController = new ReservationController($db);

require_once "controllers/UsersController.php";
$UsersController = new UsersController($db);

require_once "controllers/MessageController.php";
$MessageController = new MessageController($db);


require_once "controllers/classevolController.php";
$classevolController = new classeVolController($db);
