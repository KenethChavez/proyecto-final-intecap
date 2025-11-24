<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de compras</title>
    <link rel="stylesheet" href="css/carrito.css">
</head>
<body>

<h1 class="titulo">Tu carrito</h1>

<?php
if(!isset($_SESSION['carrito']) || count($_SESSION['carrito']) == 0){
    echo "<p>Tu carrito está vacío.</p>";
    exit;
}
?>

<div class="productos-grid">

<?php foreach($_SESSION['carrito'] as $item): ?>

    <div class="prod">
        <img src="<?php echo $item['imagen']; ?>" alt="">
        <h3><?php echo $item['nombre']; ?></h3>
        <p class="precio">Q<?php echo $item['precio']; ?></p>
        <p>Cantidad: <?php echo $item['cantidad']; ?></p>

        <a class="btn" href="quitar.php?id=<?php echo $item['id']; ?>">Quitar 1</a>
    </div>

<?php endforeach; ?>

</div>

</body>
</html>
