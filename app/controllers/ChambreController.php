<?php
// Show Error
error_reporting(E_ALL);

// Start Class to manage methods for website
class ChambreController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Obtenir une chambre par son ID
    public function getCHambreById($id)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM `chambres` WHERE idCh = ?");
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
    public function getChambreByh($id)
    {
        $stmt = mysqli_prepare($this->db, "SELECT idH FROM `chambres` WHERE idCh = ?");
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "i", $id);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }

        $result = mysqli_stmt_get_result($stmt);
        $chambre = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $chambre ? $chambre : false;
    }

    public function getChambreBeforeLast($index) {
        // Adjust this function based on how your data is retrieved.
        $stmt = mysqli_prepare($this->db, "SELECT * FROM chambres ORDER BY idCh DESC LIMIT 1 OFFSET ?");
        if (!$stmt) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $index);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        $chambre = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $chambre;
    }
    

    public function getHotelBeforeLast($offset) {
        // Construire la requête SQL en utilisant le paramètre $offset pour déterminer la position du tour
        $stmt = mysqli_prepare($this->db, "SELECT * FROM chambres ORDER BY idCh DESC LIMIT 1 OFFSET ?");
        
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
        $chambre = mysqli_fetch_assoc($result);
        
        // Fermer la déclaration
        mysqli_stmt_close($stmt);
        
        // Retourner le tour si trouvé, sinon false
        return ($chambre !== null) ? $chambre : false;
    }
    


    // Obtenir toutes les chambres avec le nom de l'hôtel correspondant
    public function getHotelNameForChambre($idCh)
    {
        // Préparer la requête SQL pour récupérer le nom de l'hôtel associé à la chambre
        $stmt = mysqli_prepare($this->db, "SELECT h.nom AS nom_hotel FROM hotels h INNER JOIN chambres c ON h.idH = c.idH WHERE c.idCh = ?");
        
        // Vérifier si la préparation de la requête a échoué
        if ($stmt == false) {
            return false;
        }
        
        // Lier le paramètre d'ID de chambre à la requête
        mysqli_stmt_bind_param($stmt, "i", $idCh);
        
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
        
        // Rechambrener le nom de l'hôtel si trouvé, sinon false
        return $nomHotel;
    }
    
    public function getAllChambres()
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM chambres order by idCh DESC ");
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

    // Ajouter une chambre
    public function ajouterAllChambres($description, $tel, $nbPl, $prix, $idH, $image, $num)
    {
        $stmt = mysqli_prepare($this->db, "INSERT INTO `chambres`(`description`, `tel`, `nbPl`, `prix`, `idH`, `image`, `num`) VALUES (?,?,?,?,?,?,?)");
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "siiidsi", $description, $tel, $nbPl, $prix, $idH, $image, $num);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $success;
    }

    // Modifier une chambre
    public function modifierChambre($description, $tel, $nbPl, $prix, $idH, $image, $num, $idChambre)
    {
        $stmt = mysqli_prepare($this->db, "UPDATE `chambres` SET `description`=?,`tel`=?,`nbPl`=?, `prix`=?,`idH`=?,`image`=? ,`num`=? WHERE `idCh`=?");
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "siiidsii", $description, $tel, $nbPl, $prix, $idH, $image, $num, $idChambre);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $success;
    }

    // Supprimer une chambre
    public function deleteChambre($idCh)
    {
        $stmt = mysqli_prepare($this->db, "DELETE FROM `chambres` WHERE `idCh`=?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idCh);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
        return true;
    }

    // Obtenir les détails de la réservation d'une chambre
    public function getReservationDetails($roomId)
    {
        $stmt = mysqli_prepare($this->db, "SELECT idR, dateD, dateF,idU FROM reservation WHERE idU = ? LIMIT 1");
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "i", $roomId);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }

        $result = mysqli_stmt_get_result($stmt);
        $reservation = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        return $reservation ? $reservation : false;
    }
    public function getAllImageByChambre()
    {
        $stmt = mysqli_prepare($this->db, "SELECT Ch.*, G.image AS image FROM chambres Ch LEFT JOIN galerie G ON Ch.idCh = G.idG");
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

    public function getImagesByGalerieId($chambreId)
{
    // Prepare the SQL statement
    $stmt = mysqli_prepare($this->db, "SELECT image FROM galerie WHERE idCh = ?");
    if ($stmt === false) {
        error_log("Erreur de préparation de la requête SQL.");
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $chambreId);
    
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        error_log("Erreur lors de l'exécution de la requête SQL.");
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    
    mysqli_stmt_close($stmt);

    return $result;
}
public function getImagesByChambreId($chambreId)
{
    $stmt = mysqli_prepare($this->db, "SELECT image FROM chambres WHERE idCh = ?");
    if ($stmt == false) {
        error_log("Erreur de préparation de la requête SQL.");
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $chambreId);
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        error_log("Erreur lors de l'exécution de la requête SQL.");
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}
public function getChambresByHotelId($hotelId)
{
    // Préparez la requête SQL pour récupérer les chambres de l'hôtel spécifié
    $query = "SELECT *
              FROM chambres
              WHERE hotelId = ?";

    // Préparez la requête
    $stmt = mysqli_prepare($this->db, $query);
    if ($stmt === false) {
        return false; // Gérer les erreurs de requête
    }

    // Liez les paramètres et exécutez la requête
    mysqli_stmt_bind_param($stmt, "i", $hotelId);
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        return false; // Gérer les erreurs d'exécution de la requête
    }

    // Récupérez les résultats de la requête
    $result = mysqli_stmt_get_result($stmt);

    // Initialisez un tableau pour stocker les chambres
    $chambres = [];

    // Parcourez les résultats et ajoutez chaque chambre au tableau
    while ($row = mysqli_fetch_assoc($result)) {
        $chambres[] = $row;
    }

    // Fermez la déclaration
    mysqli_stmt_close($stmt);

    // Retournez les chambres récupérées
    return $chambres;
}

public function getLogementsByChambreId($chambreId)
{
    // Préparez la requête SQL pour récupérer les logements de la chambre spécifiée
    $query = "SELECT L.*
              FROM logements L
              INNER JOIN chambres C ON L.idL = C.idL
              WHERE C.idCh = ?";

    // Préparez la requête
    $stmt = mysqli_prepare($this->db, $query);
    if ($stmt === false) {
        return false; // Gérer les erreurs de requête
    }

    // Liez les paramètres et exécutez la requête
    mysqli_stmt_bind_param($stmt, "i", $chambreId);
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        return false; // Gérer les erreurs d'exécution de la requête
    }

    // Récupérez les résultats de la requête
    $result = mysqli_stmt_get_result($stmt);

    // Initialisez un tableau pour stocker les logements
    $logements = [];

    // Parcourez les résultats et ajoutez chaque logement au tableau
    while ($row = mysqli_fetch_assoc($result)) {
        $logements[] = $row;
    }

    // Fermez la déclaration
    mysqli_stmt_close($stmt);

    // Retournez les logements récupérés
    return $logements;
}

public function getChambreByIdPrix($id)
{
    $stmt = mysqli_prepare($this->db, "SELECT idCh, prix FROM `chambres` WHERE idCh = ?");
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

