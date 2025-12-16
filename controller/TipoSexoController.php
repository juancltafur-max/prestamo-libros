<?php
require_once "mdels/TipoSexoModel.php";
class TipoSexoController{
    public function guardar(){
        if($_SERVER ["REQUEST_METHOD"]=="POST"){
            $tipoDocumento = $_POST["tipo_documento"];

            $modelo=new TipoSexoModel();
            $modelo->insertar($tipoDocumento);
            echo " Gero registrado correctamente.";
        }
    }
} 
?>