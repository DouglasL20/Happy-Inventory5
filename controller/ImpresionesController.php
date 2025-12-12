<?php
// controllers/ImpresionesController.php

// Asegúrate que las rutas de inclusión sean correctas
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../model/ImpresionesModel.php'; 

class ImpresionesController {
    private $impresionesModel;

    public function __construct() {
        // Asumo que Database y ImpresionesModel están correctos, si hay error aquí es por require_once
        $db = (new Database())->connect();
        $this->impresionesModel = new ImpresionesModel($db);
    }

    public function manejarPeticion() {
        
        // --- 1. MANEJO DE POST (Registro y Configuración) ---
        // La redirección POST-to-GET ahora se hace dentro de procesarFormularios()
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->procesarFormularios();
            // Ya no se necesita el header/exit aquí, pues procesarFormularios lo manejará.
            // Si el código llegara aquí después de un POST (lo cual no debería), 
            // continuaría con la parte GET de abajo para recargar la vista.
        }

        // --- 2. CONFIGURACIÓN DEL RANGO DE FECHAS (GET) ---
        // ... (La lógica de fechas es correcta, se mantiene sin cambios)
        $fecha_inicio = $_GET['fecha_inicio'] ?? null; 
        $fecha_fin = $_GET['fecha_fin'] ?? null;
        
        if (empty($fecha_inicio) || empty(date('Y-m-t', strtotime($fecha_inicio)))) { 
            $fecha_inicio = date('Y-m-01'); 
            $fecha_fin_calculada = date('Y-m-t'); 
        } else {
            $fecha_fin_calculada = $fecha_fin;
        }
        
        $fecha_actual_hoy = date('Y-m-d');
        if (strtotime($fecha_fin_calculada) > strtotime($fecha_actual_hoy)) {
            $fecha_fin = $fecha_actual_hoy;
        } else {
             $fecha_fin = $fecha_fin_calculada;
        }

        // --- 3. OBTENCIÓN Y CÁLCULO DE DATOS (Métricas para la Vista) ---
        // ... (Esta lógica es correcta)
        $estadisticas = $this->impresionesModel->getEstadisticasImpresiones($fecha_inicio, $fecha_fin);
        $precioActual = $this->impresionesModel->getPrecioPorImpresion();
        $totalImpresiones = $this->impresionesModel->getTotalImpresiones($fecha_inicio, $fecha_fin); 
        $dineroTotal = $this->impresionesModel->getDineroTotal($fecha_inicio, $fecha_fin);
        
        $mediaImpresiones = $estadisticas['media'] ?? 0;
        $medianaImpresiones = $estadisticas['mediana'] ?? 0;
        $modaImpresiones = $estadisticas['moda_intervalo'] ?? 'N/A';
        $frecuencias = $estadisticas['histograma'] ?? [];
        
        // --- 4. Cargar la Vista ---
        require __DIR__ . '/../view/impresiones_view.php';
    }

    private function procesarFormularios() {
        
        $processed = false; // Bandera para saber si se procesó algo
        
        if (isset($_POST['registrar_impresiones'])) {
            $fecha = $_POST['fecha_impresion'];
            $cantidad = (int)$_POST['cantidad_impresion'];
            
            if ($cantidad > 0) {
                $this->impresionesModel->registrarImpresiones($fecha, $cantidad);
                $processed = true;
            }
        }

        if (isset($_POST['modificar_precio'])) {
            $nuevo_precio = (float)$_POST['nuevo_precio_impresion'];
            
            if ($nuevo_precio >= 0.00) { 
                $this->impresionesModel->setPrecioPorImpresion($nuevo_precio);
                $processed = true;
            }
        }
        
        // **********************************************
        // ******* REDIRECCIÓN CORREGIDA ****************
        // **********************************************
        // Si se procesó un POST (registro o precio), redirigimos y salimos.
        if ($processed) {
             header('Location: index.php?seccion=impresiones'); 
             exit; // Detiene el script inmediatamente después de la redirección.
        }
    }
}