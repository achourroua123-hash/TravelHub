<?php
// get_tour_info.php

// Assumez que vous avez un contrôleur TourController avec une méthode pour obtenir les informations sur le tour par ID
require_once 'TourController.php'; // Assurez-vous que le fichier TourController.php est inclus et correctement configuré

// Assurez-vous que l'ID du tour est valide
if (!isset($_GET['idT'])) {
    echo json_encode(array("error" => "ID du tour non spécifié"));
    exit;
}

$idT = $_GET['idT']; // Assurez-vous de valider et de filtrer cette valeur correctement pour éviter les attaques par injection de code

$tourController = new TourController($db); // Créez une instance de votre contrôleur TourController en utilisant la connexion à la base de données appropriée ($db)

$tourInfo = $tourController->getTourInfoById($idT); // Cela peut être une méthode de votre contrôleur TourController

if (!$tourInfo) {
    echo json_encode(array("error" => "Tour non trouvé"));
    exit;
}

// Retourner les informations au format JSON
echo json_encode(array("prix" => $tourInfo['prix'], "date" => $tourInfo['daterdv']));
?>
