<?php
include("php/conexion.php");
$usuario = "chavez"; 
$password = password_hash("12345", PASSWORD_DEFAULT); 
if($conexion->query("INSERT INTO admin (usuario, password) VALUES ('$usuario', '$password')")){
    echo "Usuario admin creado";
} else {
    echo "Error: " . $conexion->error;
}
?>
