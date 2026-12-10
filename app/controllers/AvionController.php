<?php

// Gérer les erreurs
error_reporting(E_ALL);

// Définir la classe AvionController
class AvionController
{
    private $db;

    // Constructeur prenant la connexion à la base de données
    public function __construct($db)
    {
        $this->db = $db;
    }

    // Méthode pour obtenir tous les avions
    public function getAllAvions()
    {
        // Préparation de la requête
        $stmt = mysqli_prepare($this->db, "SELECT * FROM avions order by idA DESC");
        if ($stmt == false) {
            return false;
        }

        // Exécution de la requête
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }

        // Récupération des résultats
        $result = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
        return $result;
    }

    // Méthode pour ajouter un nouvel avion
    public function ajouterAvion($nom, $aeroport, $destination, $image)
    {
        // Préparation de la requête
        $stmt = mysqli_prepare($this->db, "INSERT INTO avions (nom, aeroport, destination, image) VALUES (?, ?, ?, ?)");
        if ($stmt == false) {
            return false;
        }

        // Liaison des valeurs et exécution de la requête
        mysqli_stmt_bind_param($stmt, "ssss", $nom, $aeroport, $destination, $image);
        $success = mysqli_stmt_execute($stmt);

        // Vérification de l'opération réussie
        if (!$success) {
            return false;
        }

        // Fermeture du statement
        mysqli_stmt_close($stmt);

        return true;
    }

    // Méthode pour modifier un avion
    public function modifierAvion( $nom, $aeroport, $destination, $image,$idA)
    {
        // Préparation de la requête
        $stmt = mysqli_prepare($this->db, "UPDATE avions SET nom=?, aeroport=?, destination=?, image=? WHERE idA=?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "ssssi", $nom, $aeroport, $destination, $image, $idA);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);

        return true;
    }
    public function supprimerAvion($idA)
    {
        $stmt = mysqli_prepare($this->db, "DELETE FROM avions WHERE idA=?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idA);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);

        return true;
    }
}

?>
