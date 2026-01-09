<?php
    require_once __DIR__ . '/../config/session.php';
    require_once __DIR__ . '/../app/controllers/AuthController.php';

    if (!AuthController::esAdmin()) {
        header('Location: ../public/login.php');
        exit;
    }
    /*
        - Bloquea acceso a clientes no administradores.
        - Control de roles
    */
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Panel de administración</title>
        <link rel="stylesheet" href="../public/css/estilos.css">
    </head>
    <body>

        <header>
            <div class="container">
                <h1>Administración</h1>
            </div>
        </header>

        <main>
            <div class="container">
                <h2>Panel de control</h2>
                <ul>
                    <li><a href="usuarios.php">Gestión de usuarios</a></li>
                    <li><a href="productos.php">Gestión de productos</a></li>
                    <li><a href="../public/index.php">Ver tienda</a></li>
                    <li><a href="../public/logout.php">Cerrar sesión</a></li>
                </ul>
            </div>
        </main>

        <footer>
            <div class="container">
                <p>&copy; 2026 - Proyecto DWES</p>
            </div>
        </footer>

    </body>
</html>
