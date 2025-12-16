<?php
class Database {
private $host= "localhost";
private $user= "root";
private $pass= "";
private $db = "prestamo_libros";

public $conn;

public function connect(){
    $this->conn = null;

    try {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->db
        );

        if ($this->conn->connect_error) {
            die ("Error de coneccion: " . $this->conn->connect_error);

        }
    }catch (exception $e){
        echo "Error: " . $e->getMessage();
    }

    return $this->conn;
}
}
?>