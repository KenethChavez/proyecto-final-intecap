<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php"); // si no está logueado manda al login
    exit;
}
include("php/conexion.php"); // conexión a la DB

if(isset($_POST['agregar'])){
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $descripcion = $conexion->real_escape_string($_POST['descripcion']);
    $precio = $conexion->real_escape_string($_POST['precio']);
    $categoria = $conexion->real_escape_string($_POST['categoria']);
    $imagen = $_POST['imagen']; // ruta o nombre del archivo

    $sql = "INSERT INTO productos (nombre, descripcion, precio, categoria, imagen) 
            VALUES ('$nombre', '$descripcion', '$precio', '$categoria', '$imagen')";

    if($conexion->query($sql)){
        $mensaje = "Producto agregado correctamente";
    } else {
        $mensaje = "Error: " . $conexion->error;
    }
}
?>

<h1>Panel Admin - Agregar Producto</h1>

<p>Bienvenido, <?php echo $_SESSION['admin']; ?> | <a href="logout.php">Cerrar sesión</a></p>

<?php if(isset($mensaje)) echo "<p>$mensaje</p>"; ?>

<link rel="stylesheet" href="css/admin.css">
<form method="POST">
    Nombre: <input type="text" name="nombre" required><br><br>
    Descripción: <input type="text" name="descripcion"><br><br>
    Precio: <input type="number" step="0.01" name="precio" required><br><br>
    Categoría: <input type="text" name="categoria"><br><br>
    Imagen (ruta): <input type="text" name="imagen"><br><br>
    <button type="submit" name="agregar">Agregar Producto</button>
</form>
