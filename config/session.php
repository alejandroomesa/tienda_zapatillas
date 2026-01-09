<?php
    //Inicio y control de sesiones
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    /*
        - Este archivo se incluye en todas las páginas protegidas
        - Evita errores de sesiones duplicadas.
    */
?>
