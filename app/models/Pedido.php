<?php

    //Acceso a datos con pedidos y detalles. Pertenece a capa de acceso a datos.
    require_once 'Database.php';

    class Pedido {

        //Inserta nuevo pedido y devuelve su id
        public static function crearPedido($idUsuario, $total) {
            $db = Database::conectar();
            $sql = "INSERT INTO pedidos (id_usuario, total)
                    VALUES (:id_usuario, :total)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':id_usuario' => $idUsuario,
                ':total' => $total
            ]);

            return $db->lastInsertId();
        }

        //Inserta detalle de pedido y relaciona producto con un pedido y cantidad
        public static function crearDetalle($idPedido, $idProducto, $cantidad, $precio) {
            $db = Database::conectar();
            $sql = "INSERT INTO pedido_detalle (id_pedido, id_producto, cantidad, precio)
                    VALUES (:id_pedido, :id_producto, :cantidad, :precio)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':id_pedido' => $idPedido,
                ':id_producto' => $idProducto,
                ':cantidad' => $cantidad,
                ':precio' => $precio
            ]);
        }
    }
?>