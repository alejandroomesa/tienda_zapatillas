<?php
    require_once __DIR__ . '/../app/models/Usuario.php';

    $mensaje = '';

    // Procesamiento del formulario de registro
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Se crea un nuevo usuario con rol cliente
        Usuario::crear(
            $_POST['nombre'],
            $_POST['email'],
            $_POST['password'],
            'cliente'
        );

        $mensaje = 'Usuario registrado correctamente. Ya puedes iniciar sesión.';
    }
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Registro</title>
        <link rel="stylesheet" href="css/estilos.css">
        <script src="js/script.js"></script>
    </head>
    <body>
        <header>
            <div class="container">
                <h1>Registro</h1>
            </div>
        </header>

        <main>
            <div class="container">
                <h2>Crear cuenta</h2>
                <?php if ($mensaje): ?>
                    <div class="mensaje"><?= $mensaje ?></div>
                <?php endif; ?>

                <form method="POST" onsubmit="return validarFormulario(this);">
                    <input type="text" name="nombre" placeholder="Nombre" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Contraseña" required>
                    <button type="submit">Registrarse</button>
                </form>
                <p>
                    <a href="login.php">Volver al login</a>
                </p>
            </div>
        </main>

        <footer>
            <div class="container">
                <p>&copy; 2026 - Proyecto DWES</p>
            </div>
        </footer>

    </body>
</html>