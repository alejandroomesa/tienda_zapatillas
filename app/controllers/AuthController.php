<?php
    // Controlador de autenticación.
    // Gestiona el inicio y cierre de sesión y el control de roles.

    require_once __DIR__ . '/../models/Usuario.php';
    require_once __DIR__ . '/../../config/session.php';

    class AuthController {
        // Proceso de inicio de sesión.
        // Comprueba las credenciales y guarda los datos del usuario en la sesión.
        public static function login($email, $password) {
            $usuario = Usuario::obtenerPorEmail($email);
            if ($usuario && password_verify($password, $usuario['password'])) {
                $_SESSION['usuario'] = [
                    'id' => $usuario['id'],
                    'nombre' => $usuario['nombre'],
                    'rol' => $usuario['rol']
                ];
                return true;
            }
            return false;
        }

        // Cierra la sesión del usuario.
        // La redirección se realiza desde logout.php.
        public static function logout() {
            session_destroy();
        }

        // Comprueba si el usuario autenticado es administrador.
        public static function esAdmin() {
            return isset($_SESSION['usuario']) && $_SESSION['usuario']['rol'] === 'admin';
        }

        // Comprueba si existe un usuario autenticado.
        public static function estaLogueado() {
            return isset($_SESSION['usuario']);
        }
    }
?>