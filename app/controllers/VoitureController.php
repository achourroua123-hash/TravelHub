<?php
// Show Error
error_reporting(E_ALL);

class VoitureController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getVoitureById($idVo)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM voitures WHERE idVo = ?");
        if ($stmt === false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idVo);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        $voiture = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return ($voiture !== null) ? $voiture : false;
    }

    public function getAllVoitures()
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM voitures order by idVo DESC");
        if ($stmt === false) {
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
    
    // Dans VoitureController.php




    public function ajouterVoiture($reference, $model, $prixParJour, $nbrPlace, $nbrPorts, $couleur, $moteur, $nbrCheval, $image)
    {
        $stmt = mysqli_prepare($this->db, "INSERT INTO voitures (reference, model, prixParJour, nbrPlace, nbrPorts, couleur, moteur, nbrCheval,  image) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?,?)");
        if ($stmt === false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "sssssssss", $reference, $model, $prixParJour, $nbrPlace, $nbrPorts, $couleur, $moteur, $nbrCheval, $image);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
        return true;
    }

    public function modifierVoiture($reference, $model, $prixParJour, $nbrPlace, $nbrPorts, $couleur, $moteur, $nbrCheval, $image, $idVoiture)
    {
        $stmt = mysqli_prepare($this->db, "UPDATE voitures SET reference=?, model=?, prixParJour=?, nbrPlace=?, nbrPorts=?, couleur=?, moteur=?, nbrCheval=?,  image=? WHERE idVo=?");
        if ($stmt === false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "ssiiissisi", $reference, $model, $prixParJour, $nbrPlace, $nbrPorts, $couleur, $moteur, $nbrCheval,  $image, $idVoiture);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
        return true;
    }
    
    public function supprimerVoiture($idVo)
    {
        $stmt = mysqli_prepare($this->db, "DELETE FROM voitures WHERE idVo=?");
        if ($stmt === false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idVo);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
        return true;
    }

    public function getReservationDetails($voitureId)
    {
        $stmt = mysqli_prepare($this->db, "SELECT idR, dateD, dateF ,date FROM reservation WHERE idU = ? LIMIT 1");
                if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $voitureId);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result) > 0) {
            $reservation = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);
            return $reservation;
        } else {
            
            mysqli_stmt_close($stmt);
            return false;
        }
    }


    public function getDernierVoiture()
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM voitures ORDER BY idVo DESC LIMIT 1");
        if ($stmt == false) {
            return false;
        }
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        $voiture = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return ($voiture !== null) ? $voiture : false;
    }
    public function getVoitureBeforeLast($offset) {
        // Construire la requête SQL en utilisant le paramètre $offset pour déterminer la position du tour
        $stmt = mysqli_prepare($this->db, "SELECT * FROM voitures ORDER BY idVo DESC LIMIT 1 OFFSET ?");
        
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
        $voiture = mysqli_fetch_assoc($result);
        
        // Fermer la déclaration
        mysqli_stmt_close($stmt);
        
        // Retourner le tour si trouvé, sinon false
        return ($voiture !== null) ? $voiture : false;
    }
    public function getVoituresBeforeLast($offset) {
        // Construire la requête SQL en utilisant le paramètre $offset pour déterminer la position du tour
        $stmt = mysqli_prepare($this->db, "SELECT * FROM voitures ORDER BY idVo DESC LIMIT 1 OFFSET ?");
        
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
        $voiture = mysqli_fetch_assoc($result);
        
        // Fermer la déclaration
        mysqli_stmt_close($stmt);
        
        // Retourner le tour si trouvé, sinon false
        return ($voiture !== null) ? $voiture : false;
    }

    public function getAllImagevoitures()
{
    $stmt = mysqli_prepare($this->db, "SELECT * FROM image WHERE type = 'voiture'");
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




public function getAllImageByVoiture()
{
    $stmt = mysqli_prepare($this->db, "SELECT Vo.*, G.image AS image FROM voitures Vo LEFT JOIN galerie G ON Vo.idVo = G.idG");
    if ($stmt == false) {
        return false;
    }
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        return false;
    }
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    error_log("Votre message à afficher dans la console");
    return $result;
}


public function getImagesByVoitureId($voitureId)
{
    $stmt = mysqli_prepare($this->db, "SELECT image FROM voitures WHERE idVo = ?");
    if ($stmt == false) {
        error_log("Erreur de préparation de la requête SQL.");
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $voitureId);
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        error_log("Erreur lors de l'exécution de la requête SQL.");
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}

public function getImagesByGalerieId($voitureId)
{
    // Prepare the SQL statement
    $stmt = mysqli_prepare($this->db, "SELECT image FROM galerie WHERE idVo = ?");
    if ($stmt === false) {
        error_log("Erreur de préparation de la requête SQL.");
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $voitureId);
    
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        error_log("Erreur lors de l'exécution de la requête SQL.");
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    
    mysqli_stmt_close($stmt);

    return $result;
}
public function getNombreTotalVols() {
    // Préparation de la requête SQL pour compter le nombre total de vols
    $stmt = mysqli_prepare($this->db, "SELECT COUNT(*) AS total FROM voitures");
    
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


}

