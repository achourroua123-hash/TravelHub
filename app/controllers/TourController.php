<?php
error_reporting(E_ALL);
class TourController
{
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
    }
    public function checkReservationExistence($guideId, $daterdv)
{

    // Préparer la requête SQL
    $stmt = mysqli_prepare($this->db, "SELECT COUNT(*) AS count FROM tours WHERE idU = ? AND daterdv = ? ");
    
    // Vérifier si la préparation de la requête a réussi
    if (!$stmt) {
        return false;
    }

    // Lier les paramètres à la requête
    mysqli_stmt_bind_param($stmt, "is", $guideId, $daterdv);
    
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
public function checkDestinationMatchesGuideAddress($guideId, $destination)
{
    // Préparer la requête SQL
    $stmt = mysqli_prepare($this->db, "SELECT COUNT(*) AS count FROM users WHERE idU = ? AND adress = ?");

    // Vérifier si la préparation de la requête a réussi
    if (!$stmt) {
        return false;
    }

    // Lier les paramètres à la requête
    mysqli_stmt_bind_param($stmt, "is", $guideId, $destination);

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

    // Retourner true si la destination correspond à l'adresse du guide, false sinon
    return $count > 0;
}


    public function getTourById($idT)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM tours WHERE idT =?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idT);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return ($user !== null) ? $user : false;
    }
    public function getAllTours()
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM tours order by idT DESC");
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
        public function getAllImageByTour()
{
    $stmt = mysqli_prepare($this->db, "SELECT T.*, G.image AS image FROM tours T LEFT JOIN galerie G ON T.idT = G.idG");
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
    public function getAllToursClientSide()
    {
        $stmt = mysqli_prepare($this->db, "SELECT T.*, U.nom AS nom_users FROM tours T JOIN reservation R ON T.idT = R.idfor JOIN users U ON R.idU = U.idU");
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
    
    public function getImagesByTourId($tourId)
    {
        $stmt = mysqli_prepare($this->db, "SELECT image FROM tours WHERE idT = ?");
        if ($stmt == false) {
            error_log("Erreur de préparation de la requête SQL.");
            return false;
        }

        mysqli_stmt_bind_param($stmt, "i", $tourId);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            error_log("Erreur lors de l'exécution de la requête SQL.");
            return false;
        }

        $result = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);

        return $result;
    }

    public function getImagesByGalerieId($tourId)
{
    // Prepare the SQL statement
    $stmt = mysqli_prepare($this->db, "SELECT image FROM galerie WHERE idT = ?");
    if ($stmt === false) {
        error_log("Erreur de préparation de la requête SQL.");
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $tourId);
    
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        error_log("Erreur lors de l'exécution de la requête SQL.");
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    
    mysqli_stmt_close($stmt);

    return $result;
}


    public function deleteTours($idT)
    {
        $stmt = mysqli_prepare($this->db, "DELETE FROM `tours` WHERE `idT`=?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idT);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
        return true;
    }
    public function ajouterAllTours($destination, $daterdv, $prix,$def,$idU, $image)
    {
        $stmt = mysqli_prepare($this->db, "INSERT INTO tours (destination, daterdv, prix,def,idU,image) VALUES (?,?,?,?,?,?)");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "ssisis", $destination, $daterdv, $prix,$def,$idU, $image);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
        return true;
    }
    public function ModiffierTour($destination, $daterdv, $prix,$def,$idU, $image, $idT)
    {
        $stmt = mysqli_prepare($this->db, "UPDATE tours SET destination = ?, daterdv = ?, prix = ?,def=?, idU=?,image = ? WHERE idT = ?");
        if ($stmt == false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "ssisisi", $destination, $daterdv, $prix,$def,$idU, $image, $idT);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
        return true;
    }
    public function getDernierTour()
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM tours ORDER BY idT DESC LIMIT 1");
        if ($stmt == false) {
            return false;
        }
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        $tour = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return ($tour !== null) ? $tour : false;
    }

    public function getTourBeforeLast($offset) {
        // Construire la requête SQL en utilisant le paramètre $offset pour déterminer la position du tour
        $stmt = mysqli_prepare($this->db, "SELECT * FROM tours ORDER BY idT DESC LIMIT 1 OFFSET ?");
        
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
        $tour = mysqli_fetch_assoc($result);
        
        // Fermer la déclaration
        mysqli_stmt_close($stmt);
        
        // Retourner le tour si trouvé, sinon false
        return ($tour !== null) ? $tour : false;
    }
    public function getChambreById($id)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM `tours` WHERE idT = ?");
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
    public function getNombreTotalVols() {
        // Préparation de la requête SQL pour compter le nombre total de vols
        $stmt = mysqli_prepare($this->db, "SELECT COUNT(*) AS total FROM tours");
        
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
        public function getUserNameForTour($idT)
    {
        $stmt = mysqli_prepare($this->db, "SELECT u.nom AS nom_user FROM users u INNER JOIN tours t ON u.idU= t.idU WHERE t.idT = ?");
                if ($stmt == false) {
            return false;
        }
        
        // Lier le paramètre d'ID de chambre à la requête
        mysqli_stmt_bind_param($stmt, "i", $idT);
        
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
        $nomUser = ($row !== null) ? $row['nom_user'] : false;
        
        // Fermer la déclaration
        mysqli_stmt_close($stmt);
        
        // Rechambrener le nom de l'hôtel si trouvé, sinon false
        return $nomUser;
    }
    public function getAllTourGuide($idU)
{
    $stmt = mysqli_prepare($this->db, "SELECT * FROM tours WHERE idU = ?");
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

public function getTourInfoById($idT) {
    $stmt = mysqli_prepare($this->db, "SELECT * FROM tours WHERE idT = ?");
    if ($stmt == false) {
        error_log("Erreur de préparation de la requête SQL.");
        return false;
    }
    mysqli_stmt_bind_param($stmt, "i", $idT);
    $success = mysqli_stmt_execute($stmt);
    if (!$success) {
        error_log("Erreur lors de l'exécution de la requête SQL.");
        return false;
    }
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    $tour = mysqli_fetch_assoc($result);
    return $tour ? $tour : false;
}


    
    }