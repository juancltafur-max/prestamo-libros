<?php
require_once "config/db.php";
class TipoSangreModel {
    private $conn;
    public function __construct(){
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function insertar($tipoDocumento){ 
    $sql = "INSERT INTO tiposangre(tiposangre) VALUES ('$tipoDocumento')";
    return $this-> conn->query($sql);
}
}
?>