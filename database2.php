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
$sql= "SELECT * FROM libros";
$resultado = $conn -> query($sql);
if ($resultado->num_rows > 0){
    while ($fila = $resultado->fetch_assoc()){
        echo "documento:" . $fila ["documento"] .
        "nombre_apellidos:" . $fila ["nombre_apellidos"] .
        "direccion_telefon:" . $fila ["direccion_telefono"] . "<br>";
    }
} else{ 
    echo "No hay resultados";
}
$conn->close();
?>