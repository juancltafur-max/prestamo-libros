<?php
require_once "config/db.php";
class TipoSexoModel {
    private $conn;
    public function __construct(){
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function insertar($tipoDocumento){ 
    $sql = "INSERT INTO tiposexo(genero) VALUES ('$tipoDocumento')";
    return $this-> conn->query($sql);
}
}
?>