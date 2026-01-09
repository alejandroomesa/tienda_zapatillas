<?php
    require_once __DIR__ . '/../config/session.php';
    require_once __DIR__ . '/../app/controllers/AuthController.php';
    require_once __DIR__ . '/../app/controllers/ProductoController.php';

    // Control de acceso: solo administradores
    if (!AuthController::esAdmin()) {
        header('Location: ../public/login.php');
        exit;
    }

    // Procesamiento del formulario de creación
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombreImagen = null;
        // Comprobamos si se ha subido una imagen correctamente
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
            // Generamos un nombre único para evitar sobrescribir archivos
            $nombreImagen = time() . '_' . basename($_FILES['imagen']['name']);
            $rutaDestino = __DIR__ . '/../public/img/productos/' . $nombreImagen;

            // Movemos la imagen a la carpeta pública
            move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino);
        }

        // Se crea el producto con el nombre de la imagen
        ProductoController::crear([
            'nombre' => $_POST['nombre'],
            'descripcion' => $_POST['descripcion'],
            'precio' => $_POST['precio'],
            'stock' => $_POST['stock'],
            'imagen' => $nombreImagen
        ]);
    }

    // Eliminación de producto
    if (isset($_GET['eliminar'])) {
        ProductoController::eliminar($_GET['eliminar']);
    }

    // Obtención del listado de productos
    $productos = ProductoController::listar();
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Gestión de productos</title>
        <link rel="stylesheet" href="../public/css/estilos.css">
        <script src="../public/js/script.js"></script>
    </head>
    <body>
    <header>
        <div class="container">
            <h1>Gestión de productos</h1>
        </div>
    </header>

    <main>
    <div class="container admin-container">
        <h2>Productos</h2>
        <table class="admin-table">
            <tr>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['nombre']) ?></td>
                <td><?= number_format($p['precio'], 2) ?> €</td>
                <td><?= $p['stock'] ?></td>
                <td>
                    <a class="admin-action"
                    href="?eliminar=<?= $p['id'] ?>"
                    onclick="return confirmarEliminacion();">
                        Eliminar
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <h3>Crear producto</h3>
        <form class="admin-form"
            method="POST"
            enctype="multipart/form-data"
            onsubmit="return validarFormulario(this);">
            <input type="text" name="nombre" placeholder="Nombre" required>
            <textarea name="descripcion" placeholder="Descripción"></textarea>
            <input type="number" step="0.01" name="precio" placeholder="Precio" required>
            <input type="number" name="stock" placeholder="Stock" required>
            <input type="file" name="imagen" accept="image/*" required>
            <button type="submit">Crear producto</button>
        </form>
    </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 - Proyecto DWES</p>
        </div>
    </footer>

    </body>
</html>