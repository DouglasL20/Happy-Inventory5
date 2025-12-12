
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../model/UserModel.php');

class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    /**
     * para mostrar la lista de todos los usuarios.*/
    public function index() {
        $mensaje = $_SESSION['mensaje'] ?? null;
        $tipo = $_SESSION['tipo_mensaje'] ?? null;
        unset($_SESSION['mensaje']);
        unset($_SESSION['tipo_mensaje']);
        
        $users = $this->userModel->getAll();
        
        require_once(__DIR__ . '/../view/viewUsers/index.php');
    }
    /**
     * Prepararr el formulario para la  edición de un usuario.
     */
    public function edit() {
        if (!isset($_GET['id'])) {
            header("Location: /gestion_usuarios.php"); 
            exit();
        }
        $id = (int)$_GET['id'];
        $user = $this->userModel->getById($id);

        if (!$user) {
           
            header("Location: /gestion_usuarios.php"); 
            exit();
        }
        
        
        require_once(__DIR__ . '/../view/viewUser/edit.php');
    }


    public function store() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nombre = $_POST['nombre'] ?? '';
            $correo = $_POST['correo'] ?? '';
            $contrasena_plana = $_POST['contraseña'] ?? '';
            $rol_id = $_POST['rol_id'] ?? '';

            $contrasena_hash = password_hash($contrasena_plana, PASSWORD_DEFAULT);

            $existingUser = $this->userModel->checkExists($nombre, $correo);

        if ($existingUser) {
    
            if (strtolower($existingUser['nombre']) === strtolower($nombre)) {
                $errorMessage = "El nombre de usuario '{$nombre}' ya existe.";
            } else {
                $errorMessage = "El correo electrónico '{$correo}' ya existe.";
            }

          
            $_SESSION['mensaje'] = $errorMessage;
            $_SESSION['tipo_mensaje'] = "error";

            header("Location: gestion_usuarios.php");
            exit();
        }

            $success = $this->userModel->create($nombre, $correo, $contrasena_hash,$rol_id);

            // mostrar los mesajes de éxito y errorR
            if ($success) {
                $_SESSION['mensaje'] = "Usuario registrado con éxito.";
                $_SESSION['tipo_mensaje'] = "exito";
            } else {
                $_SESSION['mensaje'] = "Error al registrar el usuario o el nombre/correo ya existe.";
                $_SESSION['tipo_mensaje'] = "error";
            }
        }
         
        header("Location: gestion_usuarios.php"); 
        exit();
    }

    /**
     * para actualizar la información  de un usuario existente.

     */
    public function update() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = $_POST['id'] ?? null;
            $nombre = $_POST['nombre'] ?? '';
            $correo = $_POST['correo'] ?? '';
            $rol_id = $_POST['rol_id'] ?? ''; 

            if ($id) {
                $success = $this->userModel->update($id, $nombre, $correo, $rol_id);
                
                if ($success) {
                    $_SESSION['mensaje'] = "Usuario modificado con éxito.";
                    $_SESSION['tipo_mensaje'] = "exito";
                } else {
                    $_SESSION['mensaje'] = "Error al modificar el usuario.";
                    $_SESSION['tipo_mensaje'] = "error";
                }
            }
        }
        header("Location: gestion_usuarios.php");
        exit();
    }

    /**
     * Para eliminación de un usuario.
     */
    public function delete() {
        if (!isset($_GET['id'])) {
            header("Location:gestion_usuarios.php"); 
            exit();
        }
        $id = (int)$_GET['id'];
        
        $success = $this->userModel->delete($id);

        if ($success) {
            $_SESSION['mensaje'] = "Usuario eliminado con éxito.";
            $_SESSION['tipo_mensaje'] = "exito";
        } else {
            $_SESSION['mensaje'] = "Error al eliminar el usuario.";
            $_SESSION['tipo_mensaje'] = "error";
        }

        header("Location:gestion_usuarios.php");
        exit();
    }

    /**
     * funcion para verificar y autentificar  usuario.
     */
    public function authenticate() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nombre = $_POST['nombre'] ?? '';
            $contrasena = $_POST['contraseña'] ?? '';

            $user = $this->userModel->getUserByNombre($nombre); 
            
            if ($user && password_verify($contrasena, $user['contraseña'])) {
                $_SESSION['usuario'] = $user['nombre'];
                $_SESSION['rol_id'] = $user['rol_id'];
       
                header("Location:../../index.php");
                exit();
            } else {
            $_SESSION['mensaje'] = "Usuario o contraseña incorrecta.";
            $_SESSION['tipo_mensaje'] = "error";

            header("Location: InicioSeccion.php");
            exit();
                
            }
        }
       
    }
    public function show($id){
            return ($this->userModel->show($id) != false) ? $this->userModel->show($id) : header("Location:index.php");
        }

    /**
     * Cierra la sesión.
     */
    public function logout() {
        session_unset();
        session_destroy();
        // Headers para prevenir cache y navegación hacia atrás
        header("Cache-Control: no-cache, no-store, must-revalidate");
        header("Pragma: no-cache");
        header("Expires: 0");
        header("Location: InicioSeccion.php");
        exit();
    }
}
