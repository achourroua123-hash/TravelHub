<?php
// Show Error
error_reporting(E_ALL);
// Start Class to manage methods for website
class ReservationController
{
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
    }
    // votre code ici debut
    public function getAllRrservations()
    {
        $stmt = mysqli_prepare($this->db, "SELECT R.*, U.nom AS nom_user FROM reservation R JOIN users U ON R.idU = U.idU order by idR DESC ");
        if ($stmt == false) {
            return false;
        }
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
        return $result;
    }
    // votre code ici debut
    public function getClassById($idV)
{
    $stmt = mysqli_prepare($this->db, "SELECT `prix` FROM classev WHERE idV = ?");
    if ($stmt == false) {
        return false;
    }
    
    mysqli_stmt_bind_param($stmt, "i", $idV); // Assuming idV is an integer
    
    // Execute the query
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        return false;
    }
    
    // Bind the result
    mysqli_stmt_bind_result($stmt, $prix);
    
    // Fetch the result
    $class = mysqli_stmt_fetch($stmt);
    
    mysqli_stmt_close($stmt);
    
    // If class is null, it means no class found with the provided id
    if (!$class) {
        return false;
    }
    
    // Return the class data
    return $class;
}
    public function getAllByTableName($tableName)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM $tableName");
        if ($stmt == false) {return false;}
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {return false;}
        $result = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
        return $result;
    }
    public function ajouterReservations($idU, $date, $etat, $type, $idfor, $dateD, $dateF,$prix,$autre,$autre1)
    {
        $stmt = mysqli_prepare($this->db, "INSERT INTO `reservation` (`idU`, `date`,`etat`, `type`, `idfor`, `dateD`, `dateF`,`prix`,`autre`,`autre1`) VALUES (?,?, ?, ?, ?, ?, ?, ?,?,?)");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "isssissiii", $idU, $date, $etat, $type, $idfor, $dateD, $dateF,$prix,$autre,$autre1);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
        return true;
    }



    public function checkReservationExistence($voitureId, $dateD, $dateA)
{
    // Vérifier si la connexion à la base de données est disponible
    if (!$this->db) {
        return false;
    }

    // Préparer la requête SQL
    $stmt = mysqli_prepare($this->db, "SELECT COUNT(*) AS count FROM reservation WHERE idfor = ? AND dateD <= ? AND dateF >= ?");
    
    // Vérifier si la préparation de la requête a réussi
    if (!$stmt) {
        return false;
    }

    // Lier les paramètres à la requête
    mysqli_stmt_bind_param($stmt, "iss", $voitureId, $dateA, $dateD);
    
    // Exécuter la requête
    $success = mysqli_stmt_execute($stmt);

    // Vérifier si l'exécution de la requête a réussi
    if (!$success) {
        // Gérer l'erreur
        return false;
    }

    // Lire le résultat de la requête
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);

    // Fermer le statement
    mysqli_stmt_close($stmt);

    // Retourner true si une réservation existe, false sinon
    return $count > 0;
}

 

    public function ModiffierReservation($idU, $date, $etat, $type, $idfor, $dateD, $dateF,$prix,$autre, $idReservation)
    {
        $stmt = mysqli_prepare($this->db, "UPDATE `reservation` SET  `idU`=?, `date`=?, `etat`=?,  `type`=?,`idfor`=?,`dateD`=?, `dateF`=?,`prix'=?,'autre'=? WHERE `idR`=?");
        if ($stmt == false) {
            return false;
        }
        // Lier les valeurs
        mysqli_stmt_bind_param($stmt, "isssissiii", $idU, $date, $etat, $type, $idfor, $dateD, $dateF,$prix,$autre,$idReservation);
        // Exécuter la requête
        $success = mysqli_stmt_execute($stmt);
        // Vérifier si l'insertion a réussi
        if (!$success) {
            // Gérer l'erreur
            return false;
        }
        // Fermer le statement
        mysqli_stmt_close($stmt);
        // Retourner true si la mise à jour a réussi
        return true;
    }
    public function deleteResrvations($idR)
    {
        $stmt = mysqli_prepare($this->db, "DELETE FROM `reservation` WHERE `idR`=?");
        if ($stmt == false) {
            return false;
        }
        // Lier les valeurs
        mysqli_stmt_bind_param($stmt, "i", $idR);
        // Exécuter la requête
        $success = mysqli_stmt_execute($stmt);
        // Vérifier si l'insertion a réussi
        if (!$success) {
            // Gérer l'erreur
            return false;
        }
        // Fermer le statement
        mysqli_stmt_close($stmt);
        // Retourner true si la suppression a réussi
        return true;
    }
    public function getForfaitsByIdType($idType)
    {
        $forfaits = array();
        if ($idType == 1) {
            $hotelController = new HotelController($this->db);
            $forfaits = $hotelController->getAllHotels();
        } elseif ($idType == 2) {
            $volController = new VolController($this->db);
            $forfaits = $volController->getAllVols();
        } elseif ($idType == 3) {
            $voitureController = new VoitureController($this->db);
            $forfaits = $voitureController->getAllVoitures();
        } elseif ($idType == 4) {
            $tourController = new TourController($this->db);
            $forfaits = $tourController->getAllTours();
        }
        return $forfaits;
    }
    public function getAllTourClient($idU)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM reservation WHERE idU = ?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idU);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        $tours = array();
        while ($tour = mysqli_fetch_assoc($result)) {
            $tours[] = $tour;
        }
        mysqli_stmt_close($stmt);
        return (!empty($tours)) ? $tours : false;
    }

 
    // votre code ici fin
}
