<?php
include("php/conexion.php");

$query = $conexion->query("SELECT * FROM productos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo Completo</title>
    <link rel="stylesheet" href="css/catalogo.css">
</head>
<body>

<h1 class="titulo">Catálogo Completo</h1>

<div class="productos-grid">

<?php if ($query->num_rows > 0): ?>

    <?php while ($row = $query->fetch_assoc()): ?>
        <div class="prod">
            <img src="<?php echo $row['imagen']; ?>" alt="">
            <h3><?php echo $row['nombre']; ?></h3>
            <p class="precio">Q<?php echo $row['precio']; ?></p>
        </div>
    <?php endwhile; ?>

<?php else: ?>
    <p>No hay productos registrados.</p>
<?php endif; ?>

</div>

</body>
</html>
