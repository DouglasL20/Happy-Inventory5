<?php 
require_once(__DIR__ . '/../config/Database.php');
class carritoModel{
    private $db;

     public function __construct() {
        $database = new Database();
        $this->db = (new Database())->connect();
    }


        public function getAll() {
          $sql = "SELECT
            p.*,          
            c.nombre_categoria AS nombre_categoria 
        FROM
            productos AS p
        INNER JOIN
            categoria AS c    
        ON
            p.categoria = c.id";

                $stmt = $this->db->prepare($sql);
                $stmt->execute();
                
                return $stmt->fetchAll(PDO::FETCH_ASSOC); 
            }


              /**
     * 
     * @param int 
     * @return array|null
     */

     public function getById($id) {
        $sql = "SELECT codigo,nombre,categoria, precio, cantidad FROM productos WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        
    
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

     public function updateStock($id, $cantidad_cambio) {
        $stmt = $this->db->prepare("UPDATE productos SET cantidad = cantidad + ? WHERE id = ?");
        $stmt->execute([$cantidad_cambio, $id]); 
        return $stmt->rowCount(); 
    }

     public function deleteCarrito($id){

         $cantidad_a_devolver = $_SESSION['carrito'][$id]['cantidad'];
        $update_stmt = $this->db->prepare("UPDATE productos SET cantidad = cantidad + ? WHERE id = ?");
        $update_stmt->execute([$cantidad_a_devolver, $id]); 

          return $update_stmt->rowCount(); 


        }



public function registrarVenta($carrito, $total_venta) {
    
    $this->db->beginTransaction(); 
    
    try {
        // registrar ventas

        $stmt_venta = $this->db->prepare("INSERT INTO ventas (total, fecha) VALUES (?, NOW())");
        
        $stmt_venta->execute([$total_venta]); 
        
 
        $id_venta = $this->db->lastInsertId(); 


     //insertar detalles de la venta en la base de datos en la tabla productosVendidos
      
        $stmt_detalle = $this->db->prepare(
            "INSERT INTO productosVendidos (id_venta, id_producto, nombre_producto, precio_unitario, cantidad_vendida) 
             VALUES (?, ?, ?, ?, ?)"
        );

        foreach ($carrito as $id_producto => $item) {
            
            $precio = $item['precio'];
            $cantidad = $item['cantidad'];
            $nombre = $item['nombre'];
            
            $parametros = [
                $id_venta,
                $id_producto,
                $nombre,
                $precio,
                $cantidad
            ];
            
            $stmt_detalle->execute($parametros);
        }
        
        // confirmar transaccion

        $this->db->commit();
        return true;

    } catch (PDOException $e) {

        // revertir transaccion

        $this->db->rollback();
        return false;
    }
}



}
?>