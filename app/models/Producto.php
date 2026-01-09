<?php
    //Modelo Producto: Interacción con la tabla productos en la base de datos
    //Capa de acceso a datos para productos (CRUD)
    require_once 'Database.php';

    class Producto {

        //Devuelve listado de todos los productos. Tanto para administrador como cliente
        public static function obtenerTodos() {
            $db = Database::conectar();
            $stmt = $db->query("SELECT * FROM productos");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        //Inserta producto en BBDD y recibe los datos desde el controlador
        public static function crear($nombre, $descripcion, $precio, $stock, $imagen) {
            $db = Database::conectar();
            $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, imagen)
                    VALUES (:nombre, :descripcion, :precio, :stock, :imagen)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':descripcion' => $descripcion,
                ':precio' => $precio,
                ':stock' => $stock,
                ':imagen' => $imagen
            ]);
        }


        //Elimina producto por id, solo para administrador
        public static function eliminar($id) {
            $db = Database::conectar();
            $stmt = $db->prepare("DELETE FROM productos WHERE id = :id");
            $stmt->execute([':id' => $id]);
        }
    }
?>