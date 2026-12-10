<?php

// Gérer les erreurs
error_reporting(E_ALL);

// Définir la classe MessageController
class MessageController
{
    private $db;

    // Constructeur prenant la connexion à la base de données
    public function __construct($db)
    {
        $this->db = $db;
    }

    // Méthode pour obtenir tous les messages
    public function getAllMessages() {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM message order by idM DESC ");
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
    public function ajouterMsg($nom,$tel, $adesse, $mail, $msg)
    {
        // Préparation de la requête
        $stmt = mysqli_prepare($this->db, "INSERT INTO message (nom,tel, adresse, mail,msg) VALUES (?, ?, ?, ?,?)");
        if ($stmt == false) {
            return false;
        }

        // Liaison des valeurs et exécution de la requête
        mysqli_stmt_bind_param($stmt, "sssss", $nom,$tel, $adesse, $mail, $msg);
        $success = mysqli_stmt_execute($stmt);

        // Vérification de l'opération réussie
        if (!$success) {
            return false;
        }

        // Fermeture du statement
        mysqli_stmt_close($stmt);

        return true;
    }   
    public function supprimerMessage($idM)
    {
        $stmt = mysqli_prepare($this->db, "DELETE FROM message WHERE idM=?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idM); // Changed from $id to $idM
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
    
        return true;
    }
    
   
}
