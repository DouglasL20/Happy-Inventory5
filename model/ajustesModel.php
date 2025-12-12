<?php

require_once 'config/database.php';

class AjustesModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function obtenerUsuarioActual($nombre_usuario) {
        $sql = "SELECT id, nombre, correo FROM users WHERE nombre = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$nombre_usuario]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarPerfil($usuario_id, $nombre, $correo) {
        $sql = "UPDATE users SET nombre = ?, correo = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre, $correo, $usuario_id]);
    }

    public function obtenerPasswordActual($nombre_usuario) {
        $sql = "SELECT contraseña FROM users WHERE nombre = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$nombre_usuario]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        return $usuario ? $usuario['contraseña'] : null;
    }

    public function cambiarPassword($usuario_id, $nueva_password_hash) {
        $sql = "UPDATE users SET contraseña = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nueva_password_hash, $usuario_id]);
    }

    public function getUsuarioByNombre($nombre_usuario) {
        return $this->obtenerUsuarioActual($nombre_usuario);
    }

    public function verificarPassword($usuario_id, $password) {
        $sql = "SELECT contraseña FROM users WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$usuario_id]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        return $usuario ? password_verify($password, $usuario['contraseña']) : false;
    }
}
?>
