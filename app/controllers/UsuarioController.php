<?php

    //Controlador para la gestión de usuarios.
    //Lógica de negocio relacionada con gestión de usuarios, solo por administradores.
    require_once __DIR__ . '/../models/Usuario.php';
    require_once __DIR__ . '/../../config/session.php';

    class UsuarioController {

        //Obtiene listado de todos los usuarios.
        public static function listar() {
            return Usuario::obtenerTodos();
        }

        //Procesa creación de nuevo usuario.
        public static function crear($datos) {
            Usuario::crear(
                $datos['nombre'],
                $datos['email'],
                $datos['password'],
                $datos['rol']
            );
        }

        //Elimina usuario por id.
        public static function eliminar($id) {
            Usuario::eliminar($id);
        }
    }
?>