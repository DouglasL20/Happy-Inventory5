<?php 
require_once(__DIR__ . '/../config/Database.php');
class productModel{
    private $db;

     public function __construct() {
        $database = new Database();
        $this->db = (new Database())->connect();
    }

  
   /**
     * insertar a la base de datos un producto.
     */

     public function create($codigo, $nombre, $categoria, $precio, $cantidad){
        $sql = "INSERT INTO productos (codigo,nombre,categoria, precio, cantidad) VALUES (?, ?, ?, ?,?)";
        $stmt = $this->db->prepare($sql);
         return $stmt->execute([$codigo, $nombre, $categoria, $precio, $cantidad]);
  

     }
     /**
     * 
     * @return array
     */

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
     /**
     * Actualizar la información de un producto.
     */
    public function update($id, $codigo, $nombre, $categoria, $precio, $cantidad){
         $stament = $this->db->prepare("UPDATE productos SET codigo = :codigo, nombre = :nombre , categoria = :categoria, precio = :precio, cantidad = :cantidad WHERE id = :id ");
             $stament->bindParam(":codigo",$codigo);
            $stament->bindParam(":nombre",$nombre);
            $stament->bindParam(":categoria",$categoria);
             $stament->bindParam(":precio",$precio);
             $stament->bindParam(":cantidad",$cantidad);
            $stament->bindParam(":id",$id);
            return ($stament->execute()) ? $id : false;
    }
     public function show($id){
            $stament = $this->db->prepare("SELECT * FROM productos where id = :id limit 1");
            $stament->bindParam(":id",$id);
            return ($stament->execute()) ? $stament->fetch() : false ;
        }
          /**
     * eliminar un producto.
     */

        public function delete($id){
        $sql = "DELETE FROM productos WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([$id]);


        }

}


?>