<?php
session_start();

$id = $_GET['id'];

if(isset($_SESSION['carrito'][$id])){
    $_SESSION['carrito'][$id]['cantidad']--;

    // Si queda en 0, eliminar del carrito
    if($_SESSION['carrito'][$id]['cantidad'] <= 0){
        unset($_SESSION['carrito'][$id]);
    }
}

header("Location: carrito.php");
?>
