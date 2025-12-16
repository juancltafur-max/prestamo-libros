<?php
$servidor="localhost";
$user= "root";
$password= "";
$base_datos="prestamo_libros";
$conn= mysqli_connect($servidor,$user,$password,$base_datos); 
if ($conn->connect_error){
    die("Error al conectarse" . $conn->connect_error);
}
echo "conexion ok";
?>
