<?php

    //Finaliza compra y muestra confirmación
    require_once __DIR__ . '/../app/controllers/CarritoController.php';
    require_once __DIR__ . '/../app/controllers/AuthController.php';

    if (!AuthController::estaLogueado()) {
        header('Location: login.php');
        exit;
    }

    CarritoController::confirmarCompra($_SESSION['usuario']['id']);
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Compra realizada</title>
        <link rel="stylesheet" href="css/estilos.css">
        <script src="js/script.js"></script>
    </head>
    <body>
        <h2>Compra realizada correctamente</h2>
        <a href="../public/logout.php">Volver a la tienda</a>
    </body>
</html>