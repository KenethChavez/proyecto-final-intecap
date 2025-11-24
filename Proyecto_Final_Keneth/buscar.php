<?php
include("php/conexion.php");

$busqueda = $_GET['q'] ?? '';
$busqueda = $conexion->real_escape_string($busqueda);

$query = $conexion->query("
    SELECT * FROM productos 
    WHERE nombre LIKE '%$busqueda%' 
    OR descripcion LIKE '%$busqueda%'
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Búsqueda: <?php echo $busqueda; ?></title>
    <link rel="stylesheet" href="css/buscar.css">
</head>
<body>

<h1 class="titulo">Resultados para: "<?php echo $busqueda; ?>"</h1>

<div class="productos-grid">

<?php if($query->num_rows > 0): ?>

    <?php while($row = $query->fetch_assoc()): ?>
        <div class="prod">
            <img src="<?php echo $row['imagen']; ?>" alt="">
            <h3><?php echo $row['nombre']; ?></h3>
            <p class="precio">Q<?php echo $row['precio']; ?></p>
        </div>
    <?php endwhile; ?>

<?php else: ?>
    <p>No se encontraron resultados.</p>
<?php endif; ?>

</div>

</body>
</html>
