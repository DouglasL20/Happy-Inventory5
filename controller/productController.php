<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../model/productModel.php');

class productController{
    private $productModel;

    public function __construct() {
        $this->productModel = new productModel();
       
    }
    /**
     * para mostrar la lista de todos los productos.*/

    public function index(){
        $mensaje = $_SESSION['mensaje'] ?? null;
        $tipo = $_SESSION['tipo_mensaje'] ?? null;
        unset($_SESSION['mensaje']);
        unset($_SESSION['tipo_mensaje']);
        
        $users = $this->productModel->getAll();
        
        require_once(__DIR__ . '/../view/viewProduct/index.php');
    }
     public function store(){
         if ($_SERVER["REQUEST_METHOD"] === "POST"){
            $codigo = $_POST['codigo'];
            $nombre = $_POST['nombre'];
            $categoria = $_POST['categoria'];
            $precio = $_POST['precio'] ;
            $cantidad = $_POST['cantidad'];

            $success = $this->productModel->create($codigo, $nombre, $categoria, $precio, $cantidad);

            // mostrar los mesajes de éxito y errorR
            if ($success) {
                $_SESSION['mensaje'] = "Producto registrado con éxito.";
                $_SESSION['tipo_mensaje'] = "exito";
            } else {
                $_SESSION['mensaje'] = "Error al registrar el Producto.";
                $_SESSION['tipo_mensaje'] = "error";
            }
        }
         
        header("Location:gestionProducto.php"); 
        exit();
    }
     /**
     * Prepararr el formulario para la  edición de un producto.
     */

      public function edit(){
        if(!isset($_GET['id']))
            {
                header("location: gestionProducto.php");
                exit();
        }
        $id = (int)$_GET['id'];
        $product = $this->productModel->getById($id);
          if (!$product) {
           
            header("Location: gestionProducto.php"); 
            exit();
        }
        require_once(__DIR__ . '/../view/viewProduct/edit.php');
    }
    /**
     * para actualizar la información  de un producto existente.

     */

    public function update(){
        if ($_SERVER["REQUEST_METHOD"] === "POST"){
            $id = $_POST['id'];
            $codigo = $_POST['codigo'];
            $nombre = $_POST['nombre'];
            $categoria = $_POST['categoria'];
            $precio = $_POST['precio'] ;
            $cantidad = $_POST['cantidad'];

             if ($id) {
                $success = $this->productModel->update($id, $codigo, $nombre, $categoria, $precio, $cantidad);
                
                if ($success) {
                    $_SESSION['mensaje'] = "Producto modificado con éxito.";
                    $_SESSION['tipo_mensaje'] = "exito";
                } else {
                    $_SESSION['mensaje'] = "Error al modificar el usuario.";
                    $_SESSION['tipo_mensaje'] = "error";
                }
            }

        }
        header("location: RegistrarProducto.php");
        exit();
    }
    /**
     * Para eliminación de un producto.
     */
    public function delete(){
          if (!isset($_GET['id'])) {
            header("Location:gestionProducto.php"); 
            exit();
        }
        $id = (int)$_GET['id'];
        
        $success = $this->productModel->delete($id);

        if ($success) {
            $_SESSION['mensaje'] = "Producto eliminado con éxito.";
            $_SESSION['tipo_mensaje'] = "exito";
        } else {
            $_SESSION['mensaje'] = "Error al eliminar el producto.";
            $_SESSION['tipo_mensaje'] = "error";
        }

        header("Location:gestionProducto.php");
        exit();

    }
     public function show($id){
            return ($this->productModel->show($id) != false) ? $this->productModel->show($id) : header("Location:index.php");
        }
    }




?>