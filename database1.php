<?php
$servidor="localhost";
$user= "root";
$password= "";
$base_datos="prestamo_libros";

$conn= new mysqli($servidor,$user,$password,$base_datos);
if ($conn->connect_error){
    die("Error al conectarse" . $conn->connect_error);
}
echo "conexion ok";


$sql= "INSERT INTO libros(documento, nombre_apellidos, direccion_telefono)
 VALUES (10185448,'juan_lopez', 3116144308)";

if ($conn->query($sql) == true) {
    echo "registro insertado corectamente";
 }else{ 
    echo "error al inisertar". $conn->error;
}
$conn->close();
?>
