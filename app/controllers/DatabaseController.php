<?php
error_reporting(E_ALL);
class DatabaseController
{
    private $link;
    public function __construct()
    {
        if (!$this->link) {
            $server = 'sql7.freesqldatabase.com';
            $login = 'sql7842969';
            $password = 'jgS3QCFxGd';
            $database = 'sql7842969';
            $port = 3306;
            try {
                $this->link = new mysqli($server, $login, $password, $database, $port);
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
