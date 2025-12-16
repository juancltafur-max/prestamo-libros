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

$sql = "UPDATE libros
       SET direccion_telefono = 3136991998
       WHERE documento = 3034020";

if ($conn->query($sql) === TRUE) {
    echo "Registro actualizado corectamente";
}else {
    echo "error al al actualzar:" . $conn->error;
}

$conn->close();
?>