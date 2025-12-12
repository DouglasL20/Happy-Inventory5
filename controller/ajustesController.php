<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../model/ajustesModel.php');

class AjustesController {
    private $ajustesModel;

    public function __construct() {
        $this->ajustesModel = new AjustesModel();
    }

    /**
     * index: Muestra la página principal de ajustes
     */
    public function index() {
        // Verificar que el usuario está logueado
        if (!isset($_SESSION['usuario'])) {
            header("Location: ../view/viewUsers/InicioSeccion.php");
            exit();
        }

        // Obtener datos del usuario actual
        $nombre_usuario = $_SESSION['usuario'];
        $datos_usuario = $this->ajustesModel->getUsuarioByNombre($nombre_usuario);
        
        // Obtener mensajes si existen
        $mensaje = $_SESSION['mensaje'] ?? null;
        $tipo_mensaje = $_SESSION['tipo_mensaje'] ?? null;
        
        // Limpiar mensajes después de obtenerlos
        unset($_SESSION['mensaje']);
        unset($_SESSION['tipo_mensaje']);
        
        // Pasar las variables a la vista
        require_once(__DIR__ . '/../view/viewAjustes.php');
    }

    /**
     * actualizarPerfil: Actualiza el nombre y correo del usuario
     */
    public function actualizarPerfil() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nombre_usuario = $_SESSION['usuario'];
            $nombre = $_POST['nombre'] ?? '';
            $correo = $_POST['correo'] ?? '';
            
            // Obtener el ID del usuario actual
            $usuario_actual = $this->ajustesModel->getUsuarioByNombre($nombre_usuario);
            $usuario_id = $usuario_actual['id'];
            
            // Actualizar perfil (sin foto)
            $success = $this->ajustesModel->actualizarPerfil($usuario_id, $nombre, $correo);

            if ($success) {
                $_SESSION['usuario'] = $nombre; // Actualizar sesión
                $_SESSION['mensaje'] = "Perfil actualizado correctamente";
                $_SESSION['tipo_mensaje'] = "exito";
            } else {
                $_SESSION['mensaje'] = "Error al actualizar el perfil";
                $_SESSION['tipo_mensaje'] = "error";
            }
        }
        
        header("Location: ajustes.php");
        exit();
    }

    /**
     * cambiarPassword: Cambia la contraseña del usuario
     */
    public function cambiarPassword() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nombre_usuario = $_SESSION['usuario'];
            $password_actual = $_POST['password_actual'] ?? '';
            $nueva_password = $_POST['nueva_password'] ?? '';
            $confirmar_password = $_POST['confirmar_password'] ?? '';

            // Obtener el ID del usuario actual
            $usuario_actual = $this->ajustesModel->getUsuarioByNombre($nombre_usuario);
            $usuario_id = $usuario_actual['id'];

            // Validaciones
            if (empty($password_actual) || empty($nueva_password) || empty($confirmar_password)) {
                $_SESSION['mensaje'] = "Todos los campos son obligatorios";
                $_SESSION['tipo_mensaje'] = "error";
            } elseif ($nueva_password !== $confirmar_password) {
                $_SESSION['mensaje'] = "Las contraseñas no coinciden";
                $_SESSION['tipo_mensaje'] = "error";
            } elseif (strlen($nueva_password) < 6) {
                $_SESSION['mensaje'] = "La contraseña debe tener al menos 6 caracteres";
                $_SESSION['tipo_mensaje'] = "error";
            } elseif (!$this->ajustesModel->verificarPassword($usuario_id, $password_actual)) {
                $_SESSION['mensaje'] = "La contraseña actual es incorrecta";
                $_SESSION['tipo_mensaje'] = "error";
            } else {
                $nueva_password_hash = password_hash($nueva_password, PASSWORD_DEFAULT);
                $success = $this->ajustesModel->cambiarPassword($usuario_id, $nueva_password_hash);

                if ($success) {
                    $_SESSION['mensaje'] = "Contraseña cambiada correctamente";
                    $_SESSION['tipo_mensaje'] = "exito";
                } else {
                    $_SESSION['mensaje'] = "Error al cambiar la contraseña";
                    $_SESSION['tipo_mensaje'] = "error";
                }
            }
        }
        
        header("Location: ajustes.php");
        exit();
    }
}
?>