<?php
error_reporting(E_ALL);
class DatabaseController
{
    private $link;
    public function __construct()
    {
        if (!$this->link) {
            $server = 'localhost';
            $login = 'root';
            $password = '';
            $database = 'travelhub';
            try {
                $this->link = new mysqli($server, $login, $password, $database);
                if ($this->link->connect_error) {
                    die('Connection failed: ' . $this->link->connect_error);
                }
                $this->link->set_charset("utf8");
            } catch (mysqli_sql_exception $e) {
                die('Problem de connexion --> ' . $e->getMessage());
            }
        }
    }
    public function getConnectionDB()
    {
        return $this->link;
    }
}