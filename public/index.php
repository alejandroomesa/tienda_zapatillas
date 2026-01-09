<?php
    // Enlace para comenzar a usar la aplicación web: http://localhost/tienda_zapatillas/public/index.php

    //Página principal de la tienda. Muestra productos y permite añadir al carrito.
    require_once __DIR__ . '/../config/session.php';
    require_once __DIR__ . '/../app/controllers/ProductoController.php';
    require_once __DIR__ . '/../app/controllers/CarritoController.php';

    // Si se recibe un producto por GET, se añade al carrito
    if (isset($_GET['add'])) {
        CarritoController::agregar($_GET['add']);
    }

    // Obtención del listado de productos
    $productos = ProductoController::listar();
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Tienda de zapatillas</title>
        <link rel="stylesheet" href="css/estilos.css">
    </head>
    <body>

    <header>
        <div class="container">
            <h1>Tienda de zapatillas</h1>
            <nav>
                <a href="carrito.php">Carrito</a>

                <?php if (isset($_SESSION['usuario'])): ?>
                    <a href="logout.php">Cerrar sesión</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="registro.php">Registro</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h2>Productos disponibles</h2>
            <?php if (empty($productos)): ?>
                <p>No hay productos disponibles.</p>
            <?php endif; ?>
            <?php foreach ($productos as $p): ?>
                <div class="producto">
                    <h3><?= $p['nombre'] ?></h3>
                    <?php if (!empty($p['imagen'])): ?>
                        <img
                            src="img/productos/<?= $p['imagen'] ?>"
                            alt="<?= $p['nombre'] ?>"
                        >
                    <?php endif; ?>
                    <p><?= $p['descripcion'] ?></p>
                    <p><strong><?= number_format($p['precio'], 2) ?> €</strong></p>
                    <a href="?add=<?= $p['id'] ?>">Añadir al carrito</a>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 - Proyecto DWES</p>
        </div>
    </footer>
    </body>
</html>