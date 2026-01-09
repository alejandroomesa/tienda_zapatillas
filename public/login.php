<?php
    // Página de inicio de sesión

    require_once __DIR__ . '/../config/session.php';
    require_once __DIR__ . '/../app/controllers/AuthController.php';

    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (AuthController::login($_POST['email'], $_POST['password'])) {
            // Redirección según rol
            if ($_SESSION['usuario']['rol'] === 'admin') {
                header('Location: ../admin/dashboard.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Credenciales incorrectas';
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <link rel="stylesheet" href="css/estilos.css">
        <script src="js/script.js"></script>
    </head>
    <body>
        <header>
            <div class="container">
                <h1>Acceso</h1>
            </div>
        </header>

        <main>
            <div class="container">
                <h2>Iniciar sesión</h2>

                <?php if ($error): ?>
                    <div class="mensaje"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST" onsubmit="return validarFormulario(this);">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Contraseña" required>
                    <button type="submit">Entrar</button>
                </form>

                <p>
                    ¿No tienes cuenta?
                    <a href="registro.php">Regístrate</a>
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