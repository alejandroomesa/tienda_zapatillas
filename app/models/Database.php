<?php
    require_once __DIR__ . '/../../config/config.php';

    class Database {

        private static $conexion = null;

        public static function conectar() {
            //Si no existe conexión previa, crear una nueva.
            //Modo error por excepciones para mejor manejo de errores.
            if (self::$conexion === null) {
                try {
                    self::$conexion = new PDO(
                        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                        DB_USER,
                        DB_PASS
                    );
                    self::$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                } catch (PDOException $e) {
                    die("Error de conexión: " . $e->getMessage());
                }
            }

            return self::$conexion;
        }
    }

    /*
        Este archivo es la puerta de acceso a la base de datos, MySQL en este caso.
        - Utiliza PDO para manejar la conexión de manera segura y eficiente.
        - Control de errores mediante excepciones.
        - Centralización de la conexión para facilitar su reutilización en toda la aplicación.
        - Separación de la configuración y el acceso a datos para mejorar la mantenibilidad.
    */
?>