<?php
Class Database{

    private mysqli $conn;

    private string $servername = "localhost";
    private string $username = "root";
    private string $pass = "root";
    private string $DBName = "MTS9307";

    // Create connection
    public function __construct() {
        try {
            $this->conn = new mysqli($this->servername, $this->username, $this->pass, $this->DBName);
        }
        catch (mysqli_sql_exception $e){
            die("Connection failed: " . $e->getCode(). ": " . $e->getMessage());
        }
    }

    // getter
    public function getConnection() {
        return $this->conn;
    }

}


?>

