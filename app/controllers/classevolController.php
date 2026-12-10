<?php
// Show Error
error_reporting(E_ALL);

// Start Class to manage methods for website
class classevolController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }
    public function getClasseById($id)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM `classev` WHERE idcl = ?");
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
    public function getClasseById1($id)
{
    $stmt = mysqli_prepare($this->db, "SELECT * FROM `classev` WHERE idcl = ?");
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
    public function getClasseByv($id)
    {
        $stmt = mysqli_prepare($this->db, "SELECT idV FROM `classev` WHERE idcl = ?");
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


    public function getClasseBeforeLast($idVol) {
        // Utiliser une requête SQL pour obtenir toutes les chambres de l'hôtel, sauf la dernière
        $stmt = mysqli_prepare($this->db,"SELECT * FROM classev CL , vols V WHERE CL.idV = V.idV ");
        
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "ii", $idVol,$idVol);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }

        $result = mysqli_stmt_get_result($stmt);
        $classe = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $classe ? $classe : false;
    }
    public function getVolNameForClasse($idcl)
    {
                $stmt = mysqli_prepare($this->db, "SELECT v.destination AS destination_vol FROM vols v INNER JOIN classev cl ON v.idV = cl.idV WHERE cl.idcl = ?");
        
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idcl);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        
        $row = mysqli_fetch_assoc($result);
        $nomVol = ($row !== null) ? $row['destination_vol'] : false;
        
        mysqli_stmt_close($stmt);
                return $nomVol;
    }
    public function getVolDepartForClasse($idcl)
    {
                $stmt = mysqli_prepare($this->db, "SELECT v.depart AS depart_vol FROM vols v INNER JOIN classev cl ON v.idV = cl.idV WHERE cl.idcl = ?");
        
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idcl);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        
        $row = mysqli_fetch_assoc($result);
        $nomVol = ($row !== null) ? $row['depart_vol'] : false;
        
        mysqli_stmt_close($stmt);
                return $nomVol;
    }
    
    
    public function getAllClasse()
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM classev order by idcl DESC");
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
    public function ajouterAllClasse($nom, $idV, $prix)
    {
        $stmt = mysqli_prepare($this->db, "INSERT INTO `classev`(`nom`, `idV`, `prix`) VALUES (?,?,?)");
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "sii", $nom, $idV, $prix);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $success;
    }

    // Modifier une chambre
    public function modifierclasse($nom, $idV, $prix, $idClasse)
    {
        $stmt = mysqli_prepare($this->db, "UPDATE `classev` SET `nom`=?,`idV`=?, `prix`=? WHERE `idcl`=?");
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "siii", $nom, $idV, $prix, $idClasse);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $success;
    }
    public function deleteClasse($idcl)
    {
        $stmt = mysqli_prepare($this->db, "DELETE FROM `classev` WHERE `idcl`=?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idcl);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
        return true;
    }
    public function getClasseByVolId($volId)
{
    $query = "SELECT *
              FROM classev
              WHERE volId = ?";
    $stmt = mysqli_prepare($this->db, $query);
    if ($stmt === false) {
        return false; 
    }
    mysqli_stmt_bind_param($stmt, "i", $volId);
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        return false; 
    }
    $result = mysqli_stmt_get_result($stmt);
    $classes = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $classes[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $classes;
}


public function getClasseByIdPrix($id)
{
    $stmt = mysqli_prepare($this->db, "SELECT idcl, prix FROM `classev` WHERE idcl = ?");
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

