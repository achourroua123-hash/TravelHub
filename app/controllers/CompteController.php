<?php
error_reporting(E_ALL);
class CompteController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }
    public function getCnxCpt($username, $password)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM `compte` WHERE `username` = ? AND `password` = ?");
        if ($stmt === false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "ss", $username, $password);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return ($user !== null) ? $user : false;
    }
    public function savedate($idU)
    {
        $date = date('Y/m/d à h:i');
        $stmt = mysqli_prepare($this->db, "UPDATE `compte` SET `last_cnx` = ? WHERE `idU` = ?");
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
    public function getCurrentUserById($idu)
    {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM `compte` WHERE `idU` = ?");
        if ($stmt === false) {
            return false;
        }
        mysqli_stmt_bind_param($stmt, "i", $idU);
        $success = mysqli_stmt_execute($stmt);
        if (!$success) {
            return false;
        }
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return ($user !== null) ? $user : false;
    }
}