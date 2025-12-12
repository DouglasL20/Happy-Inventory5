<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../model/carritoModel.php');
class carritoController{
    private $carritoModel;

    public function __construct() {
        $this->carritoModel= new carritoModel();
       
    
    }
    /**
     * para mostrar la lista de todos los productos.*/

    public function index(){
        $mensaje = $_SESSION['mensaje'] ?? null;
        $tipo = $_SESSION['tipo_mensaje'] ?? null;
        unset($_SESSION['mensaje']);
        unset($_SESSION['tipo_mensaje']);
        
        $carrito = $this->carritoModel->getAll();
        
        require_once(__DIR__ . '/../view/viewCarrito/Vender_producto.php');
    }
     // 1. agregar producto al carrito
    public function agregar() {
        $id =$_POST['producto_id'];
         $cantidad=$_POST['cantidad'];

        if ($cantidad <= 0) return false;

        $producto_db = $this->carritoModel->getById($id);
        
        if ($producto_db && $producto_db['cantidad'] >= $cantidad) {
            
            $rows_affected = $this->carritoModel->updateStock($id, -$cantidad);
            
            if ($rows_affected > 0) {
                if (!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];
                
                if(isset($_SESSION['carrito'][$id])){
                    $_SESSION['carrito'][$id]['cantidad'] += $cantidad;
                } else {
                    $_SESSION['carrito'][$id] = [
                        'nombre' => $producto_db['nombre'],
                        'precio' => $producto_db['precio'],
                        'cantidad' => $cantidad
                    ];
                }
                $_SESSION['mensaje_carrito'] = "Producto agregadooo.";
            } else {
                $_SESSION['mensaje_carrito'] = "Error al actualizar la DB.";
            }
        } else {
            $_SESSION['mensaje_carrito'] = "Stock insuficiente.";
        }
        header('location: gestionCarrito.php'); 
    }
  
 // 1.actualizar cantidad en el carrito
public function update() {
    session_start();
    
    $id_actualizar = (int)$_POST['producto_id'];
    $nueva_cantidad = (int)$_POST['nueva_cantidad'];
    
    $mensaje = "";
    if (isset($_SESSION['carrito'][$id_actualizar]) && $nueva_cantidad >= 0) {
        
        $cantidad_actual = $_SESSION['carrito'][$id_actualizar]['cantidad'];
        $diferencia = $nueva_cantidad - $cantidad_actual; 

        if ($diferencia == 0) {
            $mensaje = "No se realizaron cambios.";
            
        } elseif ($nueva_cantidad == 0) {
            $this->carritoModel->updateStock($id_actualizar, $cantidad_actual);
            
            unset($_SESSION['carrito'][$id_actualizar]);
            $mensaje = "Producto eliminado y cantidad devuelta.";

        } elseif ($diferencia > 0) {
            $producto_db = $this->carritoModel->getById($id_actualizar);
            $stock_disponible = $producto_db['cantidad'];

            if ($stock_disponible >= $diferencia) {
                
                $this->carritoModel->updateStock($id_actualizar, -$diferencia);
                
                $_SESSION['carrito'][$id_actualizar]['cantidad'] = $nueva_cantidad;
                $mensaje = "Cantidad actualizada.";
            } else {
                $mensaje = 'Stock insuficiente. Solo quedan ' . $stock_disponible . ' unidades más disponibles.';
            }

        } elseif ($diferencia < 0) {
            
            $cantidad_a_devolver = abs($diferencia); 
            $this->carritoModel->updateStock($id_actualizar, $cantidad_a_devolver);
            
            $_SESSION['carrito'][$id_actualizar]['cantidad'] = $nueva_cantidad;
            $mensaje = "Cantidad reducida y stock devuelto.";
        }
    } else {
        $mensaje = "Error: Parámetros inválidos o producto no encontrado en carrito.";
    }

    $_SESSION['mensaje_carrito'] = $mensaje;
    header('location: gestionCarrito.php');
    exit();
}
 // funcion para eliminar producto del carrito y devoler cantidad al inventario
    public function delete(){
           $id = (int)$_POST['producto_id'];
        
        $success = $this->carritoModel->deleteCarrito($id);
               
        if ($success) {
            
            unset($_SESSION['carrito'][$id]);
            $_SESSION['mensaje_carrito'] = "Producto eliminado.";
        } else {
            $_SESSION['mensaje_carrito'] = "Error al devolver la cantidad. Intente nuevamente.";
        }
       

header('location: gestionCarrito.php');
exit();

}

public function vender() {

    
    if (empty($_SESSION['carrito'])) {
        $_SESSION['mensaje_carrito'] = "El carrito está vacío. No se puede realizar la venta.";
        header('location: gestionCarrito.php');
        return;
    }

    $carrito = $_SESSION['carrito'];
    $total_venta = 0;

           // calcular el total para mostrarle al usuario cuanto esta facturando
    foreach ($carrito as $item) {
        $total_venta += $item['precio'] * $item['cantidad'];
    }


    $venta_exitosa = $this->carritoModel->registrarVenta($carrito, $total_venta);

    if ($venta_exitosa) {

                // vaciar el carrito de la sesión

        unset($_SESSION['carrito']);
        $_SESSION['mensaje_carrito'] = "¡Venta registrada con éxito! Total: $" . number_format($total_venta, 2);
    } else {
        $_SESSION['mensaje_carrito'] = "Error al registrar la venta. Por favor, revise el stock y la conexión.";
    }

    header('location: gestionCarrito.php');
    exit();
}

  
    }




?>

