<?php
// controllers/ComputadorasController.php

// Asegurarse de que estas rutas sean correctas para la autocarga o inclusión
require_once __DIR__ . '/../config/Database.php'; 
require_once __DIR__ . '/../model/ComputadorasModel.php'; 

class ComputadorasController {
    private $computadorasModel;

    public function __construct() {
        // 1. Instanciar la conexión a la base de datos (PDO)
        $db = (new Database())->connect(); 
        
        // 2. Pasar la conexión al Modelo
        $this->computadorasModel = new ComputadorasModel($db); 
    }

    public function manejarPeticion() {
        
        // =========================================================
        // 1. MANEJO DE POST (Registro y Configuración)
        // Ejecuta la lógica de guardado y redirige inmediatamente (POST-to-GET)
        // =========================================================
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->procesarFormularios();
            // Si procesarFormularios redirige, el script terminará aquí.
        }

        // =========================================================
        // 2. CONFIGURACIÓN DEL RANGO DE FECHAS (Para la consulta GET)
        // =========================================================
        // Prioriza el filtro GET, si no existe, usa el mes actual hasta hoy.
        $fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
        $fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-d');
        
        // Asegurar que la fecha final no sea futura
        $fecha_actual_hoy = date('Y-m-d');
        if (strtotime($fecha_fin) > strtotime($fecha_actual_hoy)) {
            $fecha_fin = $fecha_actual_hoy;
        }

        // =========================================================
        // 3. OBTENCIÓN Y CÁLCULO DE DATOS (Métricas para la Vista)
        // =========================================================
        // Llama al método unificado que obtiene y calcula todas las estadísticas
        $estadisticas = $this->computadorasModel->getEstadisticasUso($fecha_inicio, $fecha_fin);

        // Extracción de variables del array de estadísticas para usar en la vista
        $precioActual = $estadisticas['precio_hora'] ?? 0.00;
        
        $totalHoras = $estadisticas['total_horas'] ?? 0.00;
        $dineroTotal = $estadisticas['dinero_total'] ?? 0.00;
        $mediaHoras = $estadisticas['media'] ?? 0.00;
        $medianaHoras = $estadisticas['mediana'] ?? 0.00;
        $modaHoras = $estadisticas['moda_intervalo'] ?? 'N/A'; 
        $frecuencias = $estadisticas['histograma'] ?? []; 
        $diasAnalizados = $estadisticas['dias_analizados'] ?? 0;
        
        // =========================================================
        // 4. Cargar la Vista
        // =========================================================
        require __DIR__ . '/../view/computadoras_view.php';
    }

    /**
     * Procesa los datos de los formularios POST, actualiza el modelo y realiza la redirección.
     */
    private function procesarFormularios() {
        $processed = false;
        
        // --- Procesar registro de uso de horas ---
        if (isset($_POST['registrar_uso'])) {
            $fecha = $_POST['fecha_uso'] ?? date('Y-m-d');
            // Asegura que es un número decimal (float)
            $horas = floatval($_POST['cantidad_horas'] ?? 0.0); 
            
            if ($horas > 0) {
                // Llama al método del modelo para registrar/sumar las horas
                $this->computadorasModel->registrarUso($fecha, $horas);
                $processed = true;
            }
        }

        // --- Procesar modificación de precio por hora ---
        if (isset($_POST['modificar_precio_hora'])) {
            $nuevo_precio = floatval($_POST['nuevo_precio_hora'] ?? 0.00);
            
            if ($nuevo_precio >= 0.00) { 
                // Llama al método del modelo para actualizar el precio
                $this->computadorasModel->setPrecioPorHora($nuevo_precio);
                $processed = true;
            }
        }
        
        // Redirección POST-to-GET: Es esencial para prevenir el reenvío del formulario (F5)
        if ($processed) {
             header('Location: index.php?seccion=computadoras'); 
             exit; // Detiene la ejecución del script después de la redirección
        }
    }
}