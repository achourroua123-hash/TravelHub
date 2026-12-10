<?php
error_reporting(E_ALL);

class UsersController {
    
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }
    public function getCnxCpt($user, $mdp)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM `users` WHERE `user` = ? AND `mdp` = ?");
        if ($stmt === false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "ss", $user, $mdp);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return ($user !== null) ? $user : false;
    }public function savedate($idU)
    {
        $date = date('Y/m/d à h:i');
        $stmt = mysqli_prepare($this->db, "UPDATE `users` SET `date` = ? WHERE `idU` = ?");
        if ($stmt === false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "si", $date, $idU);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
        return true;
    }
    



    public function getAllUsers() {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM `users` order by idU DESC");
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
    public function getAllUsersG() {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM `users` WHERE type ='guide'");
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
    public function getAllUsersById($idU) {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM `users`WHERE idU=?");
        mysqli_stmt_bind_param($stmt, "i", $idU);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        mysqli_stmt_close($stmt);
        return true;
    }
    public function getUserById($id) {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM `users` WHERE `idU` = ?");
        if ($stmt === false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $id);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return ($user !== null) ? $user : false;
    }

    public function addUser($nom, $user, $mdp, $type, $avatar, $Ntel, $adress) {
        $stmt = mysqli_prepare($this->db, "INSERT INTO `users`(`nom`, `user`, `mdp`, `type`,  `avatar`, `Ntel`, `adress`, `idT`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt == false) {
            return false;
        }
        
        mysqli_stmt_bind_param($stmt, "sssssssi", $nom, $user, $mdp, $type,  $avatar, $Ntel, $adress, $idT);
        $success = mysqli_stmt_execute($stmt);
        
        if (!$success) {
            return false;
        }
        
        mysqli_stmt_close($stmt);
        
        return true;
    }
    public function addClient($nom, $user, $mdp, $type,  $avatar, $Ntel, $adress) {
        $stmt = mysqli_prepare($this->db, "INSERT INTO `users`(`nom`, `user`, `mdp`, `type`,  `avatar`, `Ntel`, `adress`) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt == false) {
            return false;
        }
        
        mysqli_stmt_bind_param($stmt, "sssssss", $nom, $user, $mdp, $type,  $avatar, $Ntel, $adress);
        $success = mysqli_stmt_execute($stmt);
        
        if (!$success) {
            return false;
        }
        
        mysqli_stmt_close($stmt);
        
        return true;
    }public function login($user, $mdp) {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM `users` WHERE `user`=? AND `mdp`=?");
        if ($stmt == false) {
            return false;
        }
        
        mysqli_stmt_bind_param($stmt, "ss", $user, $mdp);
        mysqli_stmt_execute($stmt);
        
        // Fetch the result set
        $result = mysqli_stmt_get_result($stmt);
        
        // Fetch the user data
        $user_data = mysqli_fetch_assoc($result);
        
        // If user_data is null, it means no user found with the provided credentials
        if (!$user_data) {
            return false;
        }
        
        mysqli_stmt_close($stmt);
        
        // Return the user data
        return $user_data;
    }
    
        public function updateUser($nom, $user, $mdp, $type, $avatar, $Ntel, $adress,  $idU) {
        $stmt = mysqli_prepare($this->db, "UPDATE `users` SET `nom`=?, `user`=?, `mdp`=?, `type`=?, `avatar`=?, `Ntel`=?, `adress`=? , `idT`=? WHERE `idU`=?");
        if ($stmt == false) {
            return false;
        }
        
        mysqli_stmt_bind_param($stmt, "sssssssii", $nom, $user, $mdp, $type, $avatar, $Ntel, $adress,  $idT, $idU);
        $success = mysqli_stmt_execute($stmt);
        
        if (!$success) {
            return false;
        }
        
        mysqli_stmt_close($stmt);
        
        return true;
    }
    public function updateClient($nom, $user, $mdp, $type, $avatar, $Ntel, $adress, $idU) {
        $stmt = mysqli_prepare($this->db, "UPDATE `users` SET `nom`=?, `user`=?, `mdp`=?, `type`=?, `avatar`=?, `Ntel`=?, `adress`=?  WHERE `idU`=?");
        if ($stmt == false) {
            return false;
        }
        
        mysqli_stmt_bind_param($stmt, "sssssssi", $nom, $user, $mdp, $type,  $avatar, $Ntel, $adress, $idU);
        $success = mysqli_stmt_execute($stmt);
        
        if (!$success) {
            return false;
        }
        
        mysqli_stmt_close($stmt);
        
        return true;
    }
    public function addUser1($nom, $user, $mdp, $type,  $avatar, $Ntel, $adress, $idVo) {
        $stmt = mysqli_prepare($this->db, "INSERT INTO `users`(`nom`, `user`, `mdp`, `type`, `avatar`, `Ntel`, `adress`, `idVo`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt == false) {
            return false;
        }
        
        mysqli_stmt_bind_param($stmt, "sssssssi", $nom, $user, $mdp, $type,  $avatar, $Ntel, $adress, $idVo);
        $success = mysqli_stmt_execute($stmt);
        
        if (!$success) {
            return false;
        }
        
        mysqli_stmt_close($stmt);
        
        return true;
    }

    public function updateUser1($nom, $user, $mdp, $type, $avatar, $Ntel, $adress, $idVo, $idU) {
        $stmt = mysqli_prepare($this->db, "UPDATE `users` SET `nom`=?, `user`=?, `mdp`=?, `type`=?, `avatar`=?, `Ntel`=?, `adress`=? , `idVo`=? WHERE `idU`=?");
        if ($stmt == false) {
            return false;
        }
        
        mysqli_stmt_bind_param($stmt, "sssssssii", $nom, $user, $mdp, $type, $avatar, $Ntel, $adress,  $idVo, $idU);
        $success = mysqli_stmt_execute($stmt);
        
        if (!$success) {
            return false;
        }
        
        mysqli_stmt_close($stmt);
        
        return true;
    }

    public function deleteUser($idU) {
        $stmt = mysqli_prepare($this->db, "DELETE FROM `users` WHERE `idU`=?");
        if ($stmt == false) {
            return false;
        }
        
        mysqli_stmt_bind_param($stmt, "i", $idU);
        $success = mysqli_stmt_execute($stmt);
        
        if (!$success) {
            return false;
        }
        
        mysqli_stmt_close($stmt);
        
        return true;
    }
    public function getAlltours()
    {
        $stmt = mysqli_prepare($this->db, "SELECT U.*, T.destination AS destination FROM users U JOIN tours T ON U.idT = T.idT");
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
    public function getAllvoitures1()
{
    $stmt = mysqli_prepare($this->db, "SELECT U.*, Vo.model AS model FROM users U JOIN voitures Vo ON U.idVo = Vo.idVo");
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

public function addT($idT, $idU) {
    $stmt = mysqli_prepare($this->db, "INSERT INTO `reserverguide`(`idT`, `idU`) VALUES ( ?, ?)");
    if ($stmt == false) {
        return false;
    }
    
    mysqli_stmt_bind_param($stmt, "ii", $idT, $idU);
    $success = mysqli_stmt_execute($stmt);
    
    if (!$success) {
        return false;
    }
    
    mysqli_stmt_close($stmt);
    
    return true;
}
public function getAllRoomsInotour($userId)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM reserverguide WHERE idU = ?");
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "i", $userId);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }

        $result = mysqli_stmt_get_result($stmt);
        $rooms = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rooms[] = $row['idT'];
        }

        mysqli_stmt_close($stmt);

        return $rooms;
    }
    public function getNombreTotalVols() {
        // Préparation de la requête SQL pour compter le nombre total de vols
        $stmt = mysqli_prepare($this->db, "SELECT COUNT(*) AS total FROM users");
        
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
    public function getAllRoomsInUser($userId)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM tours WHERE idU = ?");
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "i", $userId);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }

        $result = mysqli_stmt_get_result($stmt);
        $rooms = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rooms[] = $row['idT'];
        }

        mysqli_stmt_close($stmt);

        return $rooms;
    }
    
    
}

