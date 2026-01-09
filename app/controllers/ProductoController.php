<?php
    //Controlador para gestión de productos (listar, crear, eliminar)
    //Lógica de negocio relacionada con productos, intermediario entre vista y modelo.
    require_once __DIR__ . '/../models/Producto.php';
    require_once __DIR__ . '/../../config/session.php';

    class ProductoController {

        //Obtiene listado de productos desde modelo
        public static function listar() {
            return Producto::obtenerTodos();
        }

        //Crea nuevo producto con datos recibidos desde la vista
        public static function crear($datos) {
            Producto::crear(
                $datos['nombre'],
                $datos['descripcion'],
                $datos['precio'],
                $datos['stock'],
                $datos['imagen']
            );
        }

        //Elimina producto por id
        public static function eliminar($id) {
            Producto::eliminar($id);
        }
    }
?>