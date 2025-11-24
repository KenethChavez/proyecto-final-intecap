<?php
session_start();
include("php/conexion.php"); // solo una vez
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Sport</title>
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
<a href="carrito.php" class="btn">🛒 Carrito</a>

<!-- Banner -->
<div class="banner">
    <h1>Equípate para rendir al máximo</h1>
    <p>Los mejores productos deportivos para tu estilo de vida.</p>
    <a href="catalogo.php" class="btn">Ver catálogo</a>
</div>

<!-- Buscador -->
<div class="search-box">
    <form action="buscar.php" method="GET">
        <input type="text" name="q" placeholder="Buscar productos...">
        <button type="submit">Buscar</button>
    </form>
</div>

<!-- Categorías -->
<div class="categorias">
    <h2>Categorías</h2>
    <div class="cat-container">
        <div class="cat-item"><a href="categoria.php?cat=gym">Gym</a></div>
        <div class="cat-item"><a href="categoria.php?cat=futbol">Fútbol</a></div>
        <div class="cat-item"><a href="categoria.php?cat=basketball">Basketball</a></div>
        <div class="cat-item"><a href="categoria.php?cat=running">Running</a></div>
    </div>
</div>


<!-- Más vendidos -->
<h2 class="titulo">Más vendidos</h2>
<div class="productos-grid">
    <?php
    $query = $conexion->query("SELECT * FROM productos WHERE mas_vendido = 1");
    while($row = $query->fetch_assoc()):
    ?>
    <div class="prod">
        <a href="producto.php?id=<?php echo $row['id']; ?>">
            <img src="<?php echo $row['imagen']; ?>" alt="">
            <h3><?php echo $row['nombre']; ?></h3>
            <p class="precio">Q<?php echo $row['precio']; ?></p>
        </a>
    </div>
    <?php endwhile; ?>
</div>

<!-- Ofertas -->
<h2 class="titulo">Ofertas</h2>
<div class="productos-grid">
    <?php
    $query = $conexion->query("SELECT * FROM productos WHERE oferta = 1");
    while($row = $query->fetch_assoc()):
    ?>
    <div class="prod">
        <a href="producto.php?id=<?php echo $row['id']; ?>">
            <img src="<?php echo $row['imagen']; ?>" alt="">
            <h3><?php echo $row['nombre']; ?></h3>
            <p class="precio">Q<?php echo $row['precio']; ?></p>
        </a>
    </div>
    <?php endwhile; ?>
</div>

</body>
</html>
