<?php
require_once(__DIR__ . '/../config/Database.php');

class UserModel {
    private $db;

    public function __construct() {
        $database = new Database();
       $this->db = (new Database())->connect();
    }
public function getUserByNombre($nombre) {
    $sql = "SELECT id, nombre, correo, contraseña, rol_id FROM users WHERE nombre = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$nombre]);
    return $stmt->fetch(PDO::FETCH_ASSOC); 
}

    public function create($nombre, $correo, $contrasena_hash, $rol_id) {
      
        $sql = "INSERT INTO users (nombre, correo, contraseña, rol_id) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        
        
        return $stmt->execute([$nombre, $correo, $contrasena_hash, $rol_id]);
    }

    /**
     * 
     * @return array
     */

    public function getAll() {

        $sql = "SELECT
    u.*,          
    r.nombre_rol AS nombre_rol
FROM
    users AS u
INNER JOIN
    roles AS r    
ON
    u.rol_id= r.id";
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
        $sql = "SELECT id, nombre, correo, contraseña, rol_id FROM users WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        
    
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Actualizar la información de un usuario.
     */
     public function update($id,$nombre,$correo,$rol_id){
            $stament = $this->db->prepare("UPDATE users SET nombre = :nombre , correo = :correo , rol_id =:rol_id WHERE id = :id");
            $stament->bindParam(":nombre",$nombre);
            $stament->bindParam(":correo",$correo);
             $stament->bindParam(":rol_id",$rol_id);
            $stament->bindParam(":id",$id);
            return ($stament->execute()) ? $id : false;
        }
     public function show($id){
            $stament = $this->db->prepare("SELECT * FROM users where id = :id limit 1");
            $stament->bindParam(":id",$id);
            return ($stament->execute()) ? $stament->fetch() : false ;
        }
    
    /**
     * Eliminar un usuario .
     */
    public function delete($id) {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([$id]);
        
    }
    /**verificar que si un usuario ya existe en la base de datos.*/
    public function checkExists($nombre, $correo) {
    $sql = "SELECT nombre, correo FROM users WHERE nombre = ? OR correo = ? LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$nombre, $correo]);
    
    return $stmt->fetch(PDO::FETCH_ASSOC); 
}
}
