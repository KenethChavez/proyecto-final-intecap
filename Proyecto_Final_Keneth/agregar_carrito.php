<?php
session_start();

if(!isset($_POST['id'])){
    die("Error al agregar producto.");
}
$id = $_POST['id'];
$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$imagen = $_POST['imagen'];

if(!isset($_SESSION['carrito'])){
    $_SESSION['carrito'] = [];
}

// Si el producto ya existe en el carrito aumenta cantidad
if(isset($_SESSION['carrito'][$id])){
    $_SESSION['carrito'][$id]['cantidad']++;
} else {
    $_SESSION['carrito'][$id] = [
        "id" => $id,
        "nombre" => $nombre,
        "precio" => $precio,
        "imagen" => $imagen,
        "cantidad" => 1
    ];
}

header("Location: carrito.php");
?>
