<?php
error_reporting(E_ALL);


class LogementController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAllLogement1($id)
    { $stmt = mysqli_prepare($this->db, "SELECT * FROM logements WHERE idL=?");
        if ($stmt == false) {
            return false;
        }  
        mysqli_stmt_bind_param($stmt,"i",$idL);
        $success = mysqli_stmt_execute($stmt);
        if (!$success){
            return false ;
    
        }
        $result = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
        return $result;
       
    
    }

    public function getAllLogement()
    { $stmt = mysqli_prepare($this->db, "SELECT * FROM logements order by idL DESC");
        if ($stmt == false) {
            return false;
        }  
        
        $success = mysqli_stmt_execute($stmt);
        if (!$success){
            return false ;
    
        }
        $result = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
        return $result;
       
    
    }
    public function ajouterAllLogement($nom, $prix, $idH)
    {
        $stmt = mysqli_prepare($this->db, "INSERT INTO `logements`( `nom`, `prix`, `idH`) VALUES (?,?,?)");
        if ($stmt == false) {
            return false;
        } 
        // Lier les valeurs
        mysqli_stmt_bind_param($stmt, "sii", $nom, $prix, $idH);
        
        // Exécuter la requête
        $success = mysqli_stmt_execute($stmt);
        
        // Vérifier si l'insertion a réussi
        if (!$success) {
            // Gérer l'erreur
            return false;
        }
        
        // Fermer le statement
        mysqli_stmt_close($stmt);
    
        // Si toutes les insertions ont réussi, retourner true
        return true;
    }
    
    
    public function ModiffierLogement($nom,$prix,$idH,$idlogement)
    {
        $stmt = mysqli_prepare($this->db, "UPDATE `logements` SET `nom`=?,`prix`=?,`idH`=? WHERE `idL`=?");
            if ($stmt == false) {
                return false;
            }
            // Lier les valeurs
            mysqli_stmt_bind_param($stmt, "siii", $nom,$prix, $idH,$idlogement);
            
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
    public function deleteLogement($idL)
    {

        $stmt = mysqli_prepare($this->db,"DELETE FROM `logements` WHERE `idL`=?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt,"i",$idL);
        $success = mysqli_stmt_execute($stmt);
        if (!$success){
            return false ;
    
        }
    
         mysqli_stmt_close($stmt);
         return true;
        }
        
        
       
public function getLogemntById($id)
{
    $stmt = mysqli_prepare($this->db, "SELECT * FROM `logements` WHERE idL = ?");
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    $logement = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $logement ? $logement : false;
}


public function getHotelNameForLogement($idL)
{
    // Préparer la requête SQL pour récupérer le nom de l'hôtel associé à la logement
    $stmt = mysqli_prepare($this->db, "SELECT h.nom AS nom_hotel FROM hotels h INNER JOIN logements c ON h.idH = c.idH WHERE c.idL = ?");
    
    // Vérifier si la préparation de la requête a échoué
    if ($stmt == false) {
        return false;
    }
    
    // Lier le paramètre d'ID de logement à la requête
    mysqli_stmt_bind_param($stmt, "i", $idL);
    
    // Exécuter la requête
    $success = mysqli_stmt_execute($stmt);
    
    // Vérifier si l'exécution de la requête a échoué
    if (!$success) {
        return false;
    }
    
    // Récupérer le résultat de la requête
    $result = mysqli_stmt_get_result($stmt);
    
    // Récupérer le nom de l'hôtel
    $row = mysqli_fetch_assoc($result);
    $nomHotel = ($row !== null) ? $row['nom_hotel'] : false;
    
    // Fermer la déclaration
    mysqli_stmt_close($stmt);
    
    // Relogementner le nom de l'hôtel si trouvé, sinon false
    return $nomHotel;
} 
public function getlogementById($id)
{
    $stmt = mysqli_prepare($this->db, "SELECT * FROM `logements` WHERE idL = ?");
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    $classe = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $classe ? $classe : false;
} 
public function getLogementByIdPrix($id)
{
    $stmt = mysqli_prepare($this->db, "SELECT idL, prix FROM `logements` WHERE idL = ?");
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    $classe = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $classe ? $classe : false;
}


}

