<?php
error_reporting(E_ALL);

class VolController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }
    

    public function getVolById($idV)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM vols WHERE idV = ?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idV);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        $vol = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return ($vol !== null) ? $vol : false;
    }

    
    
    public function getAllVols()
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM vols order by idV DESC");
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

    public function getAllVolss()
    {
        $stmt = mysqli_prepare($this->db, "SELECT v.*, a.nom AS nom_avion FROM vols v JOIN avions a ON v.idA = a.idA");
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
    

    public function ajouterVol($depart, $dateD, $destination, $dateA, $idA, $etat, $image)
    {
        // Préparation de la requête
        $stmt = mysqli_prepare($this->db, "INSERT INTO vols (depart, dateD, destination, dateA, idA, etat, image) VALUES (?, ?,  ?, ?, ?, ?, ?)");
        if ($stmt == false) {
            return false;
        }
    
        // Liaison des valeurs et exécution de la requête
        mysqli_stmt_bind_param($stmt, "ssssiss", $depart, $dateD, $destination, $dateA, $idA, $etat, $image);
        $success = mysqli_stmt_execute($stmt);
    
        // Vérification de l'opération réussie
        if (!$success) {
            return false;
        }
    
        // Fermeture du statement
        mysqli_stmt_close($stmt);
    
        return true;
    }
    

    public function modifierVol($depart, $dateD, $destination, $dateA, $idA, $etat, $image, $idV)
    {
        // Préparation de la requête
        $stmt = mysqli_prepare($this->db, "UPDATE vols SET depart=?, dateD=?, destination=?, dateA=?, idA=?, etat=?, image=? WHERE idV=?");
        if ($stmt == false) {
            return false;
        }
    
        // Liaison des valeurs et exécution de la requête
        mysqli_stmt_bind_param($stmt, "ssssissi", $depart, $dateD, $destination, $dateA, $idA, $etat, $image, $idV);
        $success = mysqli_stmt_execute($stmt);
    
        // Vérification de l'opération réussie
        if (!$success) {
            return false;
        }
    
        // Fermeture du statement
        mysqli_stmt_close($stmt);
    
        return true;
    }
    
    

    public function supprimerVol($idV)
    {
        $stmt = mysqli_prepare($this->db, "DELETE FROM vols WHERE idV = ?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idV);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
        return true;
    }
    public function getDernierVol()
{
    $stmt = mysqli_prepare($this->db, "SELECT * FROM vols ORDER BY idV DESC LIMIT 1");
    if ($stmt == false) {
        return false;
    }
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        return false;
    }
    $result = mysqli_stmt_get_result($stmt);
    $vol = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return ($vol !== null) ? $vol : false;
}
public function getVolBeforeLast($offset) {
    // Construire la requête SQL en utilisant le paramètre $offset pour déterminer la position du vol
    $stmt = mysqli_prepare($this->db, "SELECT * FROM vols ORDER BY idV DESC LIMIT 1 OFFSET ?");
    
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
    
    // Récupérer le vol à partir du résultat
    $vol = mysqli_fetch_assoc($result);
    
    // Fermer la déclaration
    mysqli_stmt_close($stmt);
    
    // Retourner le vol si trouvé, sinon false
    return ($vol !== null) ? $vol : false;
}
public function getVolsByPage($page, $resultsPerPage) {
    // Calculer l'offset en fonction de la page demandée
    $offset = ($page - 1) * $resultsPerPage;

    // Récupérer les vols pour la page actuelle en utilisant l'offset et le nombre de résultats par page
    $query = "SELECT * FROM vols LIMIT ?, ?";
    $stmt = mysqli_prepare($this->db, $query); // Utilisation de $this->db au lieu de $this->conn
    mysqli_stmt_bind_param($stmt, "ii", $offset, $resultsPerPage);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // Récupérer le nombre total de vols
    $totalVolsQuery = "SELECT COUNT(*) AS totalVols FROM vols";
    $totalVolsResult = $this->db->query($totalVolsQuery); // Utilisation de $this->db
    $totalVols = $totalVolsResult->fetch_assoc()['totalVols'];

    return array("vols" => $result, "totalVols" => $totalVols);
}

public function getAllImageByVol()
{
    $stmt = mysqli_prepare($this->db, "SELECT V.*, G.image AS image FROM vols V LEFT JOIN galerie G ON V.idV = G.idG");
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



public function getImagesByVolId($volId)
{
    $stmt = mysqli_prepare($this->db, "SELECT image FROM vols WHERE idV = ?");
    if ($stmt == false) {
        error_log("Erreur de préparation de la requête SQL.");
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $volId);
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        error_log("Erreur lors de l'exécution de la requête SQL.");
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}

public function getImagesByGalerieId($volId)
{
// Prepare the SQL statement
$stmt = mysqli_prepare($this->db, "SELECT image FROM galerie WHERE idV = ?");
if ($stmt === false) {
    error_log("Erreur de préparation de la requête SQL.");
    return false;
}

mysqli_stmt_bind_param($stmt, "i", $volId);

$success = mysqli_stmt_execute($stmt);
if (!$success) {
    error_log("Erreur lors de l'exécution de la requête SQL.");
    return false;
}

$result = mysqli_stmt_get_result($stmt);

mysqli_stmt_close($stmt);

return $result;
}
public function getAllRoomsInVol($volId)
{
    $stmt = mysqli_prepare($this->db, "SELECT * FROM classev WHERE idV = ?");
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $volId);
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
public function getAllRoomsInVol1($volId)
{
    $stmt = mysqli_prepare($this->db, "SELECT * FROM classev WHERE idV = ?");
    if (!$stmt) {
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
        $classes[] = $row['idcl']; // Ajoutez uniquement l'ID de la classe
    }

    mysqli_stmt_close($stmt);

    return $classes;
}
public function checkReservationExistence($avionId, $dateD, $dateA)
{
    // Vérifier si la connexion à la base de données est disponible
    if (!$this->db) {
        return false;
    }

    // Préparer la requête SQL
    $stmt = mysqli_prepare($this->db, "SELECT COUNT(*) AS count FROM vols WHERE idA = ? AND dateD <= ? AND dateA >= ?");
    
    // Vérifier si la préparation de la requête a réussi
    if (!$stmt) {
        return false;
    }

    // Lier les paramètres à la requête
    mysqli_stmt_bind_param($stmt, "iss", $avionId, $dateA, $dateD);
    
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
public function getAllclasseInvol($volId)
{
    $stmt = mysqli_prepare($this->db, "SELECT * FROM classev WHERE idV = ?");
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $volId);
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    $logs = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $logs[] = $row['idV'];
    }

    mysqli_stmt_close($stmt);

    return $logs;
}
public function getNombreTotalVols() {
    // Préparation de la requête SQL pour compter le nombre total de vols
    $stmt = mysqli_prepare($this->db, "SELECT COUNT(*) AS total FROM vols");
    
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
public function getAllVolByIdAvion($idAvion) {
    // Requête SQL pour récupérer tous les vols associés à l'avion avec l'ID spécifié
    $stmt = $this->db->prepare("SELECT * FROM vols WHERE idA = ?");
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param("i", $idAvion);
    $success = $stmt->execute();
    if (!$success) {
        return false;
    }
    
    $result = $stmt->get_result();
    
    // Vérifier si des résultats ont été trouvés
    if ($result->num_rows > 0) {
        $vols = array();
        // Récupérer chaque vol et l'ajouter à un tableau
        while ($row = $result->fetch_assoc()) {
            $vols[] = $row;
        }
        // Fermer la connexion à la base de données
        $stmt->close();
        // Retourner le tableau de vols
        return $vols;
    } else {
        // Si aucun vol trouvé, retourner un tableau vide
        return array();
    }
}


}

