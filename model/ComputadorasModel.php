<?php
// model/ComputadorasModel.php

class ComputadorasModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }
    
    // =============================================================
    // CONFIGURACIÓN DE PRECIO POR HORA
    // =============================================================

    /**
     * Obtiene el precio actual por hora de uso de la computadora.
     */
    public function getPrecioPorHora(): float {
        try {
            // Asume que tienes una tabla 'configuracion'
            $stmt = $this->db->query("SELECT valor FROM configuracion WHERE clave = 'precio_computadora_hora'");
            // Si no encuentra un valor, devuelve 0.50 (valor por defecto)
            return (float)($stmt->fetchColumn() ?: 0.50); 
        } catch (PDOException $e) {
            // Manejo de error de DB
            return 0.50; 
        }
    }

    /**
     * Establece el nuevo precio por hora.
     */
    public function setPrecioPorHora(float $nuevoPrecio): bool {
        $sql = "INSERT INTO configuracion (clave, valor) VALUES ('precio_computadora_hora', :precio)
                ON DUPLICATE KEY UPDATE valor = :precio";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':precio' => $nuevoPrecio]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // =============================================================
    // REGISTRO DE DATOS
    // =============================================================

    /**
     * Registra o suma las horas de uso para una fecha específica.
     */
    public function registrarUso(string $fecha, float $horas): bool {
        // 1. Obtener el precio actual
        $precio = $this->getPrecioPorHora();
        $ingreso = $horas * $precio;

        // 2. Usar ON DUPLICATE KEY UPDATE en la tabla uso_computadoras
        $sql = "INSERT INTO uso_computadoras (fecha_uso, horas_uso, ingreso_generado) 
                VALUES (:fecha, :horas, :ingreso) 
                ON DUPLICATE KEY UPDATE 
                    horas_uso = horas_uso + VALUES(horas_uso),
                    ingreso_generado = ingreso_generado + VALUES(ingreso_generado)";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':fecha' => $fecha, 
                ':horas' => $horas, 
                ':ingreso' => $ingreso
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    // =============================================================
    // CONSULTA Y CÁLCULO DE MÉTRICAS (Igual que ImpresionesModel)
    // =============================================================

    /**
     * Consulta la DB para obtener el array de horas de uso diarias dentro del rango.
     */
    private function getHorasDiarias(string $fechaInicio, string $fechaFin): array {
        $sql = "SELECT horas_uso FROM uso_computadoras 
                WHERE fecha_uso BETWEEN :inicio AND :fin
                AND horas_uso > 0 
                ORDER BY horas_uso ASC"; // Ordenado para la mediana
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':inicio' => $fechaInicio, ':fin' => $fechaFin]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN, 0); 
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Calcula la Mediana.
     */
    private function calcularMediana(array $datos): float {
        $count = count($datos);
        if ($count === 0) return 0.0;
        
        $middle = floor($count / 2);
        
        // Impar
        if ($count % 2 === 1) {
            return $datos[$middle];
        } 
        
        // Par
        return ($datos[$middle - 1] + $datos[$middle]) / 2;
    }

    /**
     * Calcula todas las estadísticas de uso (Total, Media, Mediana, Moda) y el histograma.
     */
    public function getEstadisticasUso(string $fechaInicio, string $fechaFin): array {
        
        $usoDiario = $this->getHorasDiarias($fechaInicio, $fechaFin);
        $totalHoras = array_sum($usoDiario);
        $diasConUso = count($usoDiario);
        
        // --- 1. Cálculos de Dinero y Tendencia Central ---
        $precio = $this->getPrecioPorHora();
        $dineroTotal = $totalHoras * $precio;
        $media = $diasConUso > 0 ? $totalHoras / $diasConUso : 0;
        $mediana = $this->calcularMediana($usoDiario);

        // 1. Contar la frecuencia de cada valor entero de hora (ej: 1 hora aparece 9 veces)
    $frecuenciasHoras = array_count_values($usoDiario); 
    
    $moda = 0;
    $moda_intervalo = 'N/A';
    $histograma = [];
    
    // 2. Ordenamos las horas de forma ascendente para el gráfico (1, 2, 3...)
    ksort($frecuenciasHoras); 
    
    // 3. Formatear para el array de resultados
    foreach ($frecuenciasHoras as $horas => $frecuencia) {
        
        // La etiqueta de la clase es el número de horas entero, convertido a string
        $intervalo = (string)(int)$horas; 
        
        $histograma[] = ['intervalo' => $intervalo, 'frecuencia' => $frecuencia];
        
        // Determinar la Moda (la hora entera con mayor frecuencia)
        if ($frecuencia > $moda) {
            $moda = $frecuencia;
            // Se añade la etiqueta 'Hora(s)' para mostrar en la tarjeta de moda
            $moda_intervalo = $intervalo . ' Hora(s)'; 
        }
    }

        return [
            'total_horas' => $totalHoras,
            'dinero_total' => $dineroTotal,
            'media' => $media,
            'mediana' => $mediana,
            'moda_intervalo' => $moda_intervalo,
            'histograma' => $histograma,
            'dias_analizados' => $diasConUso,
            'precio_hora' => $precio
        ];
    }
}