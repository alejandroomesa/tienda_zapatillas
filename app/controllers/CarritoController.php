<?php

    //Lógica del carrito utilizando sesiones. Añade productos, obtiene carrito y confirma compra.
    require_once __DIR__ . '/../models/Pedido.php';
    require_once __DIR__ . '/../models/Producto.php';
    require_once __DIR__ . '/../../config/session.php';

    class CarritoController {

        //Agrega producto al carrito en sesión
        public static function agregar($idProducto) {
            if (!isset($_SESSION['carrito'])) {
                $_SESSION['carrito'] = [];
            }

            if (isset($_SESSION['carrito'][$idProducto])) {
                $_SESSION['carrito'][$idProducto]++;
            } else {
                $_SESSION['carrito'][$idProducto] = 1;
            }
        }

        //Obtiene el contenido del carrito desde sesión
        public static function obtenerCarrito() {
            return $_SESSION['carrito'] ?? [];
        }

        //Confirma compra: crea pedido y detalles en BBDD, limpia carrito en sesión
        public static function confirmarCompra($idUsuario) {
            $carrito = self::obtenerCarrito();
            $productos = Producto::obtenerTodos();

            $total = 0;
            foreach ($productos as $p) {
                if (isset($carrito[$p['id']])) {
                    $total += $p['precio'] * $carrito[$p['id']];
                }
            }

            $idPedido = Pedido::crearPedido($idUsuario, $total);

            foreach ($productos as $p) {
                if (isset($carrito[$p['id']])) {
                    Pedido::crearDetalle(
                        $idPedido,
                        $p['id'],
                        $carrito[$p['id']],
                        $p['precio']
                    );
                }
            }

            unset($_SESSION['carrito']);
        }
    }
?>