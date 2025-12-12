<?php
// model/DashboardModel.php
require_once 'config/Database.php';

class DashboardModel {
    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    // Reporte de stock bajo
    public function getStockBajo($limite = 10) {
        $sql = "SELECT * FROM productos WHERE cantidad <= ? ORDER BY cantidad ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limite]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEstadisticasGenerales() {
        $stats = [
            'total_productos' => 0,
            'stock_bajo' => 0,
            'valor_total_inventario' => 0,
            // ¡Nuevas claves para el dashboard!
            'unidades_en_stock' => 0,
            'ventas_totales_mes' => 0.00
        ];

        try {
            // 1. Total productos (Existente)
            $sql = "SELECT COUNT(*) as total FROM productos";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['total_productos'] = (int)($result['total'] ?? 0);

            // 2. Productos con stock bajo (Existente)
            $sql = "SELECT COUNT(*) as total FROM productos WHERE cantidad <= 10";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['stock_bajo'] = (int)($result['total'] ?? 0);

            // 3. Valor total del inventario (Existente)
            $sql = "SELECT COALESCE(SUM(cantidad * precio), 0) as valor_inventario FROM productos";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['valor_total_inventario'] = (float)($result['valor_inventario'] ?? 0.00);

            // ----------------------------------------------------
            // . UNIDADES TOTALES EN STOCK
            // ----------------------------------------------------
            $sql = "SELECT SUM(cantidad) AS total FROM productos";
            $stmt = $this->db->prepare($sql); $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['unidades_en_stock'] = (int)($result['total'] ?? 0);

            // ----------------------------------------------------
            // . VENTAS TOTALES DEL MES
            // ----------------------------------------------------
            $sql = "SELECT COALESCE(SUM(total), 0) AS total FROM ventas
                    WHERE MONTH(fecha) = MONTH(NOW()) AND YEAR(fecha) = YEAR(NOW())";
            $stmt = $this->db->prepare($sql); $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['ventas_totales_mes'] = (float)($result['total'] ?? 0.00);

            return $stats; // Ahora retorna 5 métricas

        } catch (PDOException $e) {

            error_log("Error en estadísticas generales: " . $e->getMessage());
            return $stats;
        }
    }

    /**
     * Obtiene el total de ventas agrupadas por mes para los últimos 6 meses.
     * Se usará para el gráfico de rendimiento.
     * @return array
     */
    public function getVentasMensuales() {
        $sql = "SELECT
                    DATE_FORMAT(fecha, '%Y-%m') AS mes_anio,
                    COALESCE(SUM(total), 0) AS total_ventas
                FROM ventas
                WHERE fecha >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                GROUP BY mes_anio
                ORDER BY mes_anio ASC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener ventas mensuales para el gráfico: " . $e->getMessage());
            return [];
        }
    }
}
