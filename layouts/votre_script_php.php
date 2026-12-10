<?php

// Inclure votre fichier de configuration de la base de données ici si nécessaire

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $user = $_POST["user"];
    $mdp = $_POST["mdp"];

    // Créer une instance de UsersController avec la connexion à la base de données
    $userController = new UsersController($db);

    // Récupérer tous les utilisateurs de la base de données
    $allUsers = $userController->getAllUsers();

    // Initialiser une variable pour vérifier si les informations d'identification sont valides
    $credentialsValid = false;

    // Parcourir tous les utilisateurs pour vérifier les informations d'identification
    foreach ($allUsers as $userData) {
        // Vérifier si les informations d'identification correspondent à un utilisateur dans la base de données
        if ($userData['user'] === $user && $userData['mdp'] === $mdp) {
            // Les informations d'identification sont valides
            $credentialsValid = true;
            break; // Sortir de la boucle dès qu'une correspondance est trouvée
        }
    }

    // Retourner la réponse au format JSON
    echo json_encode(array("success" => $credentialsValid));
}

?>
