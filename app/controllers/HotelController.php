<?php
error_reporting(E_ALL);
class HotelController
{
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
    }
    public function getAllHotels()
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM `hotels` order by idH DESC");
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
    public function ajouterAllHotels($nom, $adress, $description, $fix, $fax, $email, $image)
    {
        $stmt = mysqli_prepare($this->db, "INSERT INTO `hotels`(`nom`, `adress`, `descript`, `tel`, `fax`, `email`,`image`) VALUES (?,?,?,?,?,?,?)");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "sssssss", $nom, $adress, $description, $fix, $fax, $email, $image);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            // Gérer l'erreur
            return false;
        }
        // Fermer le statement
        mysqli_stmt_close($stmt);
        // Si toutes les insertions ont réussi, retourner true
        return true;
    }
    public function ModiffierHotel($nom, $adress, $description, $fix, $fax, $email,  $image, $idHotel)
    {
        $stmt = mysqli_prepare($this->db, "UPDATE `hotels` SET `nom`=?,`adress`=?,`descript`=?,`tel`=?,`fax`=?,`email`=?,`image`=? WHERE `idH`=?");
        if ($stmt == false) {
            return false;
        }
        // Lier les valeurs
        mysqli_stmt_bind_param($stmt, "sssssssi", $nom, $adress, $description, $fix, $fax, $email,  $image, $idHotel);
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
    public function deleteHotels($idH)
    {
        $stmt = mysqli_prepare($this->db, "DELETE FROM `hotels` WHERE `idH`=?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idH);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
        return true;
    }
 
   
    public function getAllRoomsInHotel($hotelId) {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM chambres WHERE idH = ?");
        if (!$stmt) {
                return false;
            }
        
            mysqli_stmt_bind_param($stmt, "i", $hotelId);
            $success = mysqli_stmt_execute($stmt);
            if (!$success) {
                return false;
            }
        
            $result = mysqli_stmt_get_result($stmt);
            $rooms = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $rooms[] = $row; // Ajoutez la ligne complète de la base de données à $rooms
            }
        
            mysqli_stmt_close($stmt);
        
            return $rooms;
        }
    public function getAllLogementInHotel($hotelId) {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM logements WHERE idH = ?");
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "i", $hotelId);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }

        $result = mysqli_stmt_get_result($stmt);
        $logs = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $logs[] = $row; // Ajoutez la ligne complète de la base de données à $logs
        }

        mysqli_stmt_close($stmt);

        return $logs;
    }
    
    public function getAllLogesInHotel($hotelId)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM logements WHERE idH = ?");
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "i", $hotelId);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }

        $result = mysqli_stmt_get_result($stmt);
        $loges = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $loges[] = $row['idL'];
        }

        mysqli_stmt_close($stmt);

        return $loges;
    }

    
        public function getDernierHotel()
        {
            $stmt = mysqli_prepare($this->db, "SELECT * FROM hotels ORDER BY idH DESC LIMIT 1");
            if ($stmt == false) {
                return false;
            }
            $success = mysqli_stmt_execute($stmt);
            if (!$success) {
                return false;
            }
            $result = mysqli_stmt_get_result($stmt);
            $hotel = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);
            return ($hotel !== null) ? $hotel : false;
        }
       
        
public function getHotelBeforeLast($offset) {
    // Construire la requête SQL en utilisant le paramètre $offset pour déterminer la position du tour
    $stmt = mysqli_prepare($this->db, "SELECT * FROM hotels ORDER BY idH DESC LIMIT 1 OFFSET ?");
    
    // Vérifier si la préparation de la requête a échoué
    if ($stmt == false) {
        return false;
    }
    
    // Lier le paramètre d'offset à la requête
    mysqli_stmt_bind_param($stmt, "i", $offset);
    
    // Exécuter la requête
    $success = mysqli_stmt_execute($stmt);
    
    // Vérifier si l'exécution de la requête a échoué
    if (!$success) {
        return false;
    }
    
    // Récupérer le résultat de la requête
    $result = mysqli_stmt_get_result($stmt);
    
    // Récupérer le tour à partir du résultat
    $hotel = mysqli_fetch_assoc($result);
    
    // Fermer la déclaration
    mysqli_stmt_close($stmt);
    
    // Retourner le tour si trouvé, sinon false
    return ($hotel !== null) ? $hotel : false;
}
public function getPrixChambreNbPl2($hotelId)
{
    // Préparer la requête SQL pour récupérer le prix de la chambre avec nbPl=2
    $stmt = mysqli_prepare($this->db, "SELECT prix FROM chambres WHERE idH = ? AND nbPl = 2 LIMIT 1");

    // Vérifier si la préparation de la requête a échoué
    if ($stmt == false) {
        return false;
    }

    // Lier le paramètre d'ID de l'hôtel à la requête
    mysqli_stmt_bind_param($stmt, "i", $hotelId);

    // Exécuter la requête
    $success = mysqli_stmt_execute($stmt);

    // Vérifier si l'exécution de la requête a échoué
    if (!$success) {
        return false;
    }

    // Récupérer le résultat de la requête
    $result = mysqli_stmt_get_result($stmt);

    // Récupérer le prix de la chambre
    $row = mysqli_fetch_assoc($result);
    $prix = ($row !== null) ? $row['prix'] : false;

    // Fermer la déclaration
    mysqli_stmt_close($stmt);

    // Retourner le prix de la chambre si trouvé, sinon false
    return $prix;
}
public function getImagesByHotelId($hotelId)
{
    $stmt = mysqli_prepare($this->db, "SELECT image FROM hotels WHERE idH = ?");
    if ($stmt == false) {
        error_log("Erreur de préparation de la requête SQL.");
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $hotelId);
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        error_log("Erreur lors de l'exécution de la requête SQL.");
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}
public function getImagesByGalerieId($hotelId)
{
    // Prepare the SQL statement
    $stmt = mysqli_prepare($this->db, "SELECT image FROM galerie WHERE idH = ?");
    if ($stmt === false) {
        error_log("Erreur de préparation de la requête SQL.");
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $hotelId);
    
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        error_log("Erreur lors de l'exécution de la requête SQL.");
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    
    mysqli_stmt_close($stmt);

    return $result;
}
public function getHotelById($idH)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM hotels WHERE idH =?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idH);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return ($user !== null) ? $user : false;
    }
    public function getNombreTotalVols() {
        // Préparation de la requête SQL pour compter le nombre total de hotels
        $stmt = mysqli_prepare($this->db, "SELECT COUNT(*) AS total FROM hotels");
        
        // Vérification de la préparation de la requête
        if ($stmt == false) {
            // En cas d'erreur, afficher un message et retourner 0
            error_log("Erreur de préparation de la requête SQL.");
            return 0;
        }
        
        // Exécution de la requête
        $success = mysqli_stmt_execute($stmt);
        
        // Vérification de l'exécution de la requête
        if (!$success) {
            // En cas d'erreur, afficher un message et retourner 0
            error_log("Erreur lors de l'exécution de la requête SQL.");
            return 0;
        }
        
        // Récupération du résultat de la requête
        $result = mysqli_stmt_get_result($stmt);
        
        // Vérification du résultat de la requête
        if (!$result) {
            // En cas d'erreur, afficher un message et retourner 0
            error_log("Erreur lors de la récupération du résultat de la requête SQL.");
            return 0;
        }
        
        // Récupération du nombre total de vols à partir du résultat
        $row = mysqli_fetch_assoc($result);
        $nombreTotalVols = $row['total'];
        
        // Fermeture du statement
        mysqli_stmt_close($stmt);
        
        // Retour du nombre total de vols
        return $nombreTotalVols;
    }
    

    // votre code ici fin
}