<?php
    require_once __DIR__ . '/../app/controllers/UsuarioController.php';
    require_once __DIR__ . '/../app/controllers/AuthController.php';

    //Solo acceso para administradores. Página para gestión de usuarios.

    //Comprueba que el usuario sea admin
    if (!AuthController::esAdmin()) {
        header('Location: ../public/login.php');
        exit;
    }

    //Envía datos al controlador (crea o elimina)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        UsuarioController::crear($_POST);
    }

    if (isset($_GET['eliminar'])) {
        UsuarioController::eliminar($_GET['eliminar']);
    }

    $usuarios = UsuarioController::listar();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Gestión de usuarios</title>
        <link rel="stylesheet" href="../public/css/estilos.css">
        <script src="../public/js/script.js"></script>
    </head>
    <body>
        <header>
            <div class="container">
                <h1>Gestión de usuarios</h1>
            </div>
        </header>

        <main>
            <div class="container admin-container">
                <h2>Usuarios</h2>
                <table class="admin-table">
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                    <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['nombre']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['rol']) ?></td>
                        <td>
                            <a class="admin-action"
                            href="?eliminar=<?= $u['id'] ?>"
                            onclick="return confirmarEliminacion();">
                                Eliminar
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                <h3>Crear usuario</h3>
                <form class="admin-form"
                    method="POST"
                    onsubmit="return validarFormulario(this);">
                    <input type="text" name="nombre" placeholder="Nombre" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Contraseña" required>
                    <select name="rol">
                        <option value="cliente">Cliente</option>
                        <option value="admin">Administrador</option>
                    </select>
                    <button type="submit">Crear usuario</button>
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