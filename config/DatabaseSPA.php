<?php
// config/DatabaseSPA.php - conexión a la base de datos para SPA
class DatabaseSPA {
    private $host = 'localhost';
    private $db_name = 'spa_texts_db';
    private $username = 'root';
    private $password = '';
    private $conn;

    public function connect() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            error_log('DatabaseSPA connection error: ' . $e->getMessage());
        }
        return $this->conn;
    }
}
