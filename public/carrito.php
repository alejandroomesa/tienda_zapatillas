<?php

    //Muestra productos añadidos por usuario y permite confirmar la compra
    require_once __DIR__ . '/../app/controllers/CarritoController.php';
    require_once __DIR__ . '/../app/controllers/AuthController.php';
    require_once __DIR__ . '/../app/controllers/ProductoController.php';

    if (!AuthController::estaLogueado()) {
        header('Location: login.php');
        exit;
    }

    $carrito = CarritoController::obtenerCarrito();
    $productos = ProductoController::listar();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Carrito</title>
        <link rel="stylesheet" href="css/estilos.css">
    </head>
    <body>
        <header>
            <div class="container">
                <h1>Carrito de la compra</h1>
            </div>
        </header>

        <main>
            <div class="container">
                <h2>Productos en el carrito</h2>
                <ul>
                <?php foreach ($productos as $p): ?>
                    <?php if (isset($carrito[$p['id']])): ?>
                        <li><?= $p['nombre'] ?> (<?= $carrito[$p['id']] ?>)</li>
                    <?php endif; ?>
                <?php endforeach; ?>
                </ul>
                <a href="confirmar_compra.php">Confirmar compra</a>
            </div>
        </main>

        <footer>
            <div class="container">
                <p>&copy; 2026 - Proyecto DWES</p>
            </div>
        </footer>
    </body>
</html>
