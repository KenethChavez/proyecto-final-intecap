<?php
$conexion = new mysqli("localhost", "root", "", "tienda_sport");

if($conexion->connect_error){
    die("Error de conexión: " . $conexion->connect_error);
}
?>
