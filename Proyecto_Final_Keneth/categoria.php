<?php
include("php/conexion.php");

$categoria = $_GET['cat'];
$categoria = $conexion->real_escape_string($categoria);

$query = $conexion->query("SELECT * FROM productos WHERE categoria = '$categoria'");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categoría - <?php echo ucfirst($categoria); ?></title>
    <link rel="stylesheet" href="css/categoria.css">
</head>
<body>

<h1 class="titulo">Productos de <?php echo ucfirst($categoria); ?></h1>

<div class="productos-grid">

<?php if($query->num_rows > 0): ?>

    <?php while($row = $query->fetch_assoc()): ?>
        <div class="prod">
    <a href="producto.php?id=<?php echo $row['id']; ?>">
        <img src="<?php echo $row['imagen']; ?>" alt="">
        <h3><?php echo $row['nombre']; ?></h3>
        <p class="precio">Q<?php echo $row['precio']; ?></p>
    </a>
</div>

    <?php endwhile; ?>

<?php else: ?>
    <p>No hay productos en esta categoría.</p>
<?php endif; ?>

</div>
<?php
session_start();
include("php/conexion.php");
?>


</body>
</html>
