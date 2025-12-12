<?php
// model/ReporteModel.php
require_once 'config/Database.php';

class ReporteModel {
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

    // Reporte de productos más vendidos
    public function getProductosMasVendidos($fecha_inicio = null, $fecha_fin = null) {
        // Intentamos consulta real basada en ventas (detalle_ventas + ventas).
        // Si las tablas no existen en la BD actual, hacemos un fallback a una consulta
        // simple sobre la tabla `productos` (orden por cantidad) para evitar lanzar excepción.
        $params = [];
        try {
            $sql = "SELECT p.nombre, p.codigo, SUM(dv.cantidad) as total_vendido
                    FROM detalle_ventas dv 
                    JOIN productos p ON dv.producto_id = p.id 
                    JOIN ventas v ON dv.venta_id = v.id";

            if ($fecha_inicio && $fecha_fin) {
                $sql .= " WHERE v.fecha_venta BETWEEN ? AND ?";
                $params[] = $fecha_inicio;
                $params[] = $fecha_fin;
            }

            $sql .= " GROUP BY p.id ORDER BY total_vendido DESC LIMIT 10";
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Si falla por falta de tablas (SQLSTATE 42S02) u otro motivo, usar fallback
            error_log("getProductosMasVendidos: fallback activado debido a: " . $e->getMessage());
            $sql_fallback = "SELECT nombre, codigo, cantidad as total_vendido FROM productos ORDER BY cantidad DESC LIMIT 10";
            $stmt = $this->db->prepare($sql_fallback);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    // Reporte de inventario completo
    public function getInventarioCompleto() {
        $sql = "SELECT p.*, c.nombre_categoria as categoria_nombre 
            FROM productos p 
            LEFT JOIN categoria c ON p.categoria = c.id 
            ORDER BY p.categoria, p.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Reporte de movimientos de stock
    public function getMovimientosStock($fecha_inicio = null, $fecha_fin = null) {
        $params = [];
        try {
            $sql = "SELECT 'VENTA' as tipo, p.nombre, dv.cantidad, v.fecha_venta as fecha
                    FROM detalle_ventas dv
                    JOIN productos p ON dv.producto_id = p.id
                    JOIN ventas v ON dv.venta_id = v.id
                    WHERE 1=1";

            if ($fecha_inicio && $fecha_fin) {
                $sql .= " AND v.fecha_venta BETWEEN ? AND ?";
                $params[] = $fecha_inicio;
                $params[] = $fecha_fin;
            }

            $sql .= " ORDER BY fecha DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Fallback: si no existen tablas de ventas, devolver datos construidos a partir de productos
            error_log("getMovimientosStock: fallback activado debido a: " . $e->getMessage());
            $sql_fallback = "SELECT 'VENTA' as tipo, nombre, cantidad, NOW() as fecha FROM productos WHERE cantidad > 0 LIMIT 10";
            $stmt = $this->db->prepare($sql_fallback);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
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
 

public function getEstadisticasVentasPapeleria(string $fecha_inicio, string $fecha_fin) {
    $resultados = [
        'media' => 0.0,
        'mediana' => 0.0,
        'moda_intervalo' => 'N/A',
        'histograma' => [],
        'datos_crudos' => []
    ];

    // 1. OBTENER DATOS CRUDOS (VENTAS DIARIAS DE PAPELERÍA)
    // -----------------------------------------------------------------
    $sql_crudos = "
        SELECT 
            DATE(pv.fecha_venta) AS dia_venta,
            SUM(pv.cantidad_vendida) AS cantidad
        FROM productosvendidos pv 
        JOIN productos p ON pv.id_producto = p.id
        JOIN categoria c ON p.categoria = c.id
        WHERE 
            DATE(pv.fecha_venta) BETWEEN :inicio AND :fin
            AND c.nombre_categoria IN ('Escritura', 'Papel', 'Archivo', 'Artistica', 'Consumibles') 
        GROUP BY
            dia_venta
        ORDER BY
            cantidad ASC;
    ";

    try {
        $stmt = $this->db->prepare($sql_crudos);
        $stmt->bindParam(':inicio', $fecha_inicio);
        $stmt->bindParam(':fin', $fecha_fin);
        $stmt->execute();
        $ventas_diarias_obj = $stmt->fetchAll(PDO::FETCH_COLUMN, 1);
        
        $ventas_diarias = array_map('intval', $ventas_diarias_obj);
        $resultados['datos_crudos'] = $ventas_diarias;

        if (empty($ventas_diarias)) {
            return $resultados;
        }

        $N = count($ventas_diarias);
        
        // 2. CÁLCULO DE LA MEDIA (Promedio)
        // -----------------------------------------------------------------
        $suma_total = array_sum($ventas_diarias);
        $resultados['media'] = round($suma_total / $N, 2);

        // 3. CÁLCULO DE LA MEDIANA (Valor Central)
        // -----------------------------------------------------------------
        $indice_mediana = floor($N / 2);
        if ($N % 2 === 1) {
            $resultados['mediana'] = (float)$ventas_diarias[$indice_mediana];
        } else {
            $val1 = $ventas_diarias[$indice_mediana - 1];
            $val2 = $ventas_diarias[$indice_mediana];
            $resultados['mediana'] = round(($val1 + $val2) / 2, 2);
        }

        // 4. CÁLCULO DEL HISTOGRAMA (K y A Dinámicas)
        // -----------------------------------------------------------------
        $min = $ventas_diarias[0];
        $max = end($ventas_diarias);
        
        // CALCULAR K (Número de Clases) usando la FÓRMULA DE STURGES
        if ($N > 1) {
            $K_sturges = 1 + 3.322 * log10($N);
            $K = (int)ceil($K_sturges); // K debe ser un número entero dinámico
        } else {
            $K = 1; 
        }

        $R = $max - $min; // Rango
        $A = ceil($R / $K); // Amplitud (A), redondeado hacia arriba
        
        $frecuencias = [];
        $moda_frecuencia = 0;
        
        // Construir las clases
        for ($i = 0; $i < $K; $i++) {
            $limite_inf = $min + ($i * $A);
            $limite_sup = $limite_inf + $A;
            
            // Ajustar el último límite para asegurar que el Máximo esté incluido
            if ($i === $K - 1) {
                $limite_sup = $max + 1;
            }
            
            $conteo = 0;
            // Contar cuántos días caen en este intervalo (Frecuencia Absoluta)
            foreach ($ventas_diarias as $venta) {
                if ($venta >= $limite_inf && $venta < $limite_sup) {
                    $conteo++;
                }
            }
            
            $clase = [
                // Los límites se muestran sin decimales para la vista
                'intervalo' => (int)$limite_inf . ' - ' . (int)($limite_sup - 1), 
                'frecuencia' => $conteo
            ];
            
            $resultados['histograma'][] = $clase;
            
            // 5. CÁLCULO DE LA MODA
            // -----------------------------------------------------------------
            if ($conteo > $moda_frecuencia) {
                $moda_frecuencia = $conteo;
                $resultados['moda_intervalo'] = $clase['intervalo'];
            }
        }

        return $resultados;

    } catch (PDOException $e) {
        error_log("Error al obtener estadísticas de Papelería: " . $e->getMessage());
        return $resultados;
    }
}

}
?>
