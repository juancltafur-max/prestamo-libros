<?php

$controller=$_GET ["controller"]??"";
$action = $_GET ["action"] ?? "";

switch ($controller){ 

     case "tipoDocumento":
     require_once "controller/TipoDocumentoController.php";
     $ctrl=new TipoDocumentoController();
     $ctrl->guardar();
    break;

        case "TipoSexo":
            require_once "controller/TipoSexoController.php";
            $ctrl=new TipoSexoController();
        $ctrl->guardar();
        break;

    

      case "TipoSangre":
            require_once "controller/TipoSangreController.php";
            $ctrl=new TipoSangreController();
        $ctrl->guardar();
        break;

    default: 

    echo "Bienvenido alsistema MVC";

}
?>