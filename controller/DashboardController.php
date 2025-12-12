<?php
// controllers/DashboardController.php

// Asegura que la sesión esté iniciada al comienzo.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusión del Modelo. Asegúrate que la ruta sea correcta.
require_once(__DIR__ . '/../model/ReporteModel.php');

class DashboardController {
    private $reporteModel;

    public function __construct() {
        // Inicializa el Modelo. Asumimos que ReporteModel maneja su propia conexión DB.
        $this->reporteModel = new ReporteModel();
    }

    public function index() {
        
        // ----------------------------------------------------
        // MANEJO DE FECHAS (Lectura de URL y Definición por defecto)
        // ----------------------------------------------------
        
        // 1. INTENTAR LEER FECHAS DE LA URL (Parámetros GET)
        $fecha_inicio = $_GET['fecha_inicio'] ?? null;
        $fecha_fin = $_GET['fecha_fin'] ?? null;
        
        // 2. LÓGICA CONDICIONAL: Si no se pasó la fecha por la URL, usar el mes actual
        if (empty($fecha_inicio) || empty($fecha_fin)) {
            
            // Definición de las fechas para el mes actual
            // NOTA: Ajusta tu zona horaria real.
            $timezone = new DateTimeZone('America/Caracas'); 
            $fecha_actual = new DateTime('now', $timezone);
            
            $fecha_inicio = $fecha_actual->format('Y-m-01'); // Primer día del mes
            $fecha_fin = $fecha_actual->format('Y-m-t');      // Último día del mes
            $mes_reporte = $fecha_actual->format('F Y');     // Nombre del mes para el título
            
        } else {
            // Si las fechas se leyeron de la URL, las usamos y definimos el mes_reporte
            $timestamp = strtotime($fecha_inicio);
            $mes_reporte = date('F Y', $timestamp); 
        }
        
        // ----------------------------------------------------
        // OBTENCIÓN DE DATOS Y MÉTRICAS
        // ----------------------------------------------------
        
        // 1. Obtener métricas de la DB (Ventas, Ganancias, etc.)
        $stats = $this->reporteModel->getEstadisticasGenerales();
        
        // 2. Obtener datos para el gráfico de rendimiento (Ventas Mensuales)
        $datosGrafico = $this->reporteModel->getVentasMensuales();
        
        // 3. Obtener estadísticas de Papelería (usando el rango de fechas definido)
        $reporteData = $this->reporteModel->getEstadisticasVentasPapeleria($fecha_inicio, $fecha_fin);
        
        // 4. Obtener la lista de productos con bajo stock (ej. umbral de 10)
        $low_stock_products = $this->reporteModel->getStockBajo(10); 

        // ----------------------------------------------------
        // PREPARACIÓN DE VARIABLES PARA LA VISTA
        // ----------------------------------------------------
        
        // Añadir datos complejos al array principal de estadísticas
        $stats['datos_grafico'] = $datosGrafico;
        $stats['reporte_estadistico'] = $reporteData;
        
        // Añadir el mes analizado para el título de la vista
        $stats['mes_reporte'] = $mes_reporte; 
        
        // Incluir la vista del dashboard.
        // $stats y $low_stock_products estarán disponibles en viewDashboard.php
        include(__DIR__ . '/../view/viewDashboard.php'); 
    }
}
?>