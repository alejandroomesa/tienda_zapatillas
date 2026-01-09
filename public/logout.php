<?php
    require_once __DIR__ . '/../config/session.php';
    require_once __DIR__ . '/../app/controllers/AuthController.php';

    // Destruye la sesión del usuario
    AuthController::logout();

    // Redirige al login
    header('Location: login.php');
    exit;
?>