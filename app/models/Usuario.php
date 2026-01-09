<?php
    //Modelo que solo accede a la base de datos
    require_once 'Database.php';

    //Contiene métodos para CRUD de usuarios y autenticación. Este archivo se encarga de interactuar con BBDD.
    
    class Usuario {
        //Obtiene usuario a partir de su email, durante proceso de autenticación.
        public static function obtenerPorEmail($email) {   
            $db = Database::conectar();
            $sql = "SELECT * FROM usuarios WHERE email = :email";
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        //Devuelve listado de todos los usuarios, para uso de administración. (RF01)
        public static function obtenerTodos() {
            $db = Database::conectar();
            $stmt = $db->query("SELECT id, nombre, email, rol FROM usuarios");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        //Nuevo usuario (RF01), contraseña hasheada mediante password_hash.
        public static function crear($nombre, $email, $password, $rol) {
            $db = Database::conectar();
            $sql = "INSERT INTO usuarios (nombre, email, password, rol)
                    VALUES (:nombre, :email, :password, :rol)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':email' => $email,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':rol' => $rol
            ]);
        }

        //Elimina usuario por id (RF01), solo para administradores.
        public static function eliminar($id) {
            $db = Database::conectar();
            $stmt = $db->prepare("DELETE FROM usuarios WHERE id = :id");
            $stmt->execute([':id' => $id]);
        }
    }
?>