<?php
// models/ImpresionesModel.php

require_once __DIR__ . '/../config/Database.php';

// model/ImpresionesModel.php

class ImpresionesModel {
    private $db;
    
    // Asumimos que la tabla de configuración se llama impresiones_config
    private $config_table = 'impresiones_config'; 
    private $impresiones_table = 'impresiones_diarias';

    public function __construct($db) {
        $this->db = $db;
    }

    // ===================================================================
    //  MÉTODOS CRUD BÁSICOS (Mantenidos para registro)
    // ===================================================================

    public function registrarImpresiones(string $fecha, int $cantidad): bool {
        $sql = "INSERT INTO {$this->impresiones_table} (fecha, impresiones) VALUES (?, ?)
                ON DUPLICATE KEY UPDATE impresiones = impresiones + ?";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$fecha, $cantidad, $cantidad]);
        } catch (PDOException $e) {
            error_log("Error al registrar impresiones: " . $e->getMessage());
            return false;
        }
    }

    public function setPrecioPorImpresion(float $precio): bool {
        $sql = "INSERT INTO {$this->config_table} (id, precio_por_impresion) VALUES (1, ?)
                ON DUPLICATE KEY UPDATE precio_por_impresion = VALUES(precio_por_impresion)";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$precio]);
        } catch (PDOException $e) {
            error_log("Error al establecer precio: " . $e->getMessage());
            return false;
        }
    }
    
    // ===================================================================
    //  MÉTODOS DE OBTENCIÓN DE DATOS Y ESTADÍSTICAS
    // ===================================================================

    /**
     * Obtiene los datos crudos de impresiones diarias dentro de un rango.
     * @return array Array de enteros [cantidad1, cantidad2, ...]
     */
    private function getDatosImpresionesCrudos(string $fecha_inicio, string $fecha_fin): array {
        $sql = "
            SELECT 
                impresiones
            FROM {$this->impresiones_table}
            WHERE fecha BETWEEN :inicio AND :fin
            ORDER BY impresiones ASC;
        ";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':inicio', $fecha_inicio);
            $stmt->bindParam(':fin', $fecha_fin);
            $stmt->execute();
            
            // Obtener las impresiones como un array de strings/ints en la segunda columna
            $datos_obj = $stmt->fetchAll(PDO::FETCH_COLUMN, 0); 
            // Aseguramos que sean enteros para los cálculos estadísticos
            return array_map('intval', $datos_obj); 
            
        } catch (PDOException $e) {
            error_log("Error al obtener datos crudos de impresiones: " . $e->getMessage());
            return [];
        }
    }

    public function getPrecioPorImpresion(): float {
        $sql = "SELECT precio_por_impresion FROM {$this->config_table} WHERE id = 1";
        try {
            $stmt = $this->db->query($sql);
            return (float)$stmt->fetchColumn() ?: 0.00;
        } catch (PDOException $e) {
            error_log("Error al obtener precio por impresión: " . $e->getMessage());
            return 0.00;
        }
    }

    public function getTotalImpresiones(string $fecha_inicio, string $fecha_fin): int {
        $sql = "SELECT COALESCE(SUM(impresiones), 0) FROM {$this->impresiones_table} 
                WHERE fecha BETWEEN :inicio AND :fin";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':inicio', $fecha_inicio);
            $stmt->bindParam(':fin', $fecha_fin);
            $stmt->execute();
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error al obtener total de impresiones: " . $e->getMessage());
            return 0;
        }
    }

    public function getDineroTotal(string $fecha_inicio, string $fecha_fin): float {
        $total = $this->getTotalImpresiones($fecha_inicio, $fecha_fin);
        $precio = $this->getPrecioPorImpresion();
        return round($total * $precio, 2);
    }
    
    // ===================================================================
    //  MÉTODOS DE CÁLCULO ESTADÍSTICO (Mediana y Media)
    // ===================================================================

    private function calcularMedia(array $datos): float {
        $N = count($datos);
        if ($N === 0) return 0.0;
        $suma_total = array_sum($datos);
        return round($suma_total / $N, 2);
    }

    private function calcularMediana(array $datos): float {
        $N = count($datos);
        if ($N === 0) return 0.0;
        
        // Los datos ya están ordenados por el SQL query de getDatosImpresionesCrudos
        $indice_mediana = floor($N / 2);
        
        if ($N % 2 === 1) {
            // Número impar de elementos
            return (float)$datos[$indice_mediana];
        } else {
            // Número par de elementos, promedio de los dos centrales
            $val1 = $datos[$indice_mediana - 1];
            $val2 = $datos[$indice_mediana];
            return round(($val1 + $val2) / 2, 2);
        }
    }

    // ===================================================================
    //  MÉTODOS DE CÁLCULO AVANZADO (Histograma y Moda)
    // ===================================================================

    /**
     * Calcula la distribución de frecuencias, la moda por intervalo y la media/mediana.
     * ESTE ES EL MÉTODO PRINCIPAL LLAMADO POR EL CONTROLLER.
     */
    public function getEstadisticasImpresiones(string $fecha_inicio, string $fecha_fin): array {
        $resultados = [
            'media' => 0.0,
            'mediana' => 0.0,
            'moda_intervalo' => 'N/A',
            'histograma' => [],
            'datos_crudos' => []
        ];
        
        $ventas_diarias = $this->getDatosImpresionesCrudos($fecha_inicio, $fecha_fin);
        
        if (empty($ventas_diarias)) {
            return $resultados;
        }

        $resultados['datos_crudos'] = $ventas_diarias;
        $N = count($ventas_diarias);
        
        // 1. CÁLCULO DE MEDIA Y MEDIANA (delegado a funciones privadas)
        $resultados['media'] = $this->calcularMedia($ventas_diarias);
        $resultados['mediana'] = $this->calcularMediana($ventas_diarias);

        // 2. CÁLCULO DEL HISTOGRAMA (K y A Dinámicas)
        $min = $ventas_diarias[0];
        $max = end($ventas_diarias);
        
        // Fórmula de STURGES para K (Número de Clases)
        if ($N > 1) {
            $K_sturges = 1 + 3.322 * log10($N);
            $K = (int)ceil($K_sturges);
        } else {
            $K = 1; 
        }

        $R = $max - $min; // Rango
        $A = ($K > 0) ? ceil($R / $K) : 1; // Amplitud (A), asegurando división por cero
        
        $frecuencias = [];
        $moda_frecuencia = 0;
        
        // Construir las clases
        for ($i = 0; $i < $K; $i++) {
            $limite_inf = $min + ($i * $A);
            $limite_sup = $limite_inf + $A;
            
            // Ajustar el último límite para asegurar que el Máximo esté incluido
            if ($i === $K - 1) {
                // Usamos un pequeño margen de error para incluir el máximo sin excederlo
                $limite_sup = $max + 0.001; 
            }
            
            $conteo = 0;
            // Contar cuántos días caen en este intervalo (Frecuencia Absoluta)
            foreach ($ventas_diarias as $venta) {
                if ($venta >= $limite_inf && $venta < $limite_sup) {
                    $conteo++;
                }
            }
            
            $clase = [
                // Los límites se muestran como enteros para claridad en la vista
                'limite_inf' => (int)$limite_inf,
                'limite_sup' => (int)($limite_inf + $A - 1), // Límite superior inclusivo
                'intervalo' => (int)$limite_inf . ' - ' . (int)($limite_inf + $A - 1), 
                'frecuencia' => $conteo
            ];
            
            $resultados['histograma'][] = $clase;
            
            // 3. CÁLCULO DE LA MODA POR INTERVALO
            if ($conteo > $moda_frecuencia) {
                $moda_frecuencia = $conteo;
                $resultados['moda_intervalo'] = $clase['intervalo'];
            }
        }

        return $resultados;
    }
}