<?php
include("php/conexion.php");

if (!isset($_GET['id'])) {
    die("Producto no encontrado.");
}

$id = intval($_GET['id']);

$query = $conexion->query("SELECT * FROM productos WHERE id = $id LIMIT 1");

if ($query->num_rows == 0) {
    die("Producto no encontrado.");
}

$producto = $query->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $producto['nombre']; ?></title>
    <link rel="stylesheet" href="css/producto.css">
</head>
<body>

<div class="producto-detalle">

    <img class="prod-img" src="<?php echo $producto['imagen']; ?>" alt="">

    <div class="prod-info">
        <h1><?php echo $producto['nombre']; ?></h1>
        <h2 class="precio">Q<?php echo $producto['precio']; ?></h2>

        <p class="descripcion">
            <?php echo $producto['descripcion']; ?>
        </p>

        <form action="agregar_carrito.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
    <input type="hidden" name="nombre" value="<?php echo $producto['nombre']; ?>">
    <input type="hidden" name="precio" value="<?php echo $producto['precio']; ?>">
    <input type="hidden" name="imagen" value="<?php echo $producto['imagen']; ?>">

    <button class="btn">Agregar al carrito</button>
</form>

    </div>

</div>
<?php
session_start();
include("php/conexion.php");
?>


</body>
</html>
