<?php
require_once "mdels/TipoSangreModel.php";
class TipoSangreController{
    public function guardar(){
        if($_SERVER ["REQUEST_METHOD"]=="POST"){
            $TipoSangre = $_POST["tiposangre"];

            $modelo=new TipoSangreModel();
            $modelo->insertar($TipoSangre);
            echo " tipo de sangre registrado correctamente.";
        }
    }
} 
?>