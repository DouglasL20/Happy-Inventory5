<?php
// controller/ReporteController.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../model/ReporteModel.php');

class ReporteController {
    private $reporteModel;

    public function __construct() {
        $this->reporteModel = new ReporteModel();
    }

    public function index() {
        // Verificar permisos
        if ($_SESSION['rol_id'] != 1) {
            $_SESSION['mensaje'] = "No tienes permisos para acceder a reportes";
            $_SESSION['tipo_mensaje'] = "error";
            header("Location: ../index.php");
            exit();
        }

        $stats = $this->reporteModel->getEstadisticasGenerales();
        require_once(__DIR__ . '/../view/viewUsers/informes.php');
    }

    public function generarReporte() {
        if ($_SESSION['rol_id'] != 1) {
            header("Location: ../index.php");
            exit();
        }

        $tipo_reporte = $_GET['tipo'] ?? 'inventario';
        $fecha_inicio = $_GET['fecha_inicio'] ?? null;
        $fecha_fin = $_GET['fecha_fin'] ?? null;

        switch($tipo_reporte) {
            case 'stock-bajo':
                $data = $this->reporteModel->getStockBajo();
                $titulo = "Reporte de Stock Bajo";
                break;
            
            case 'mas-vendidos':
                $data = $this->reporteModel->getProductosMasVendidos($fecha_inicio, $fecha_fin);
                $titulo = "Productos Más Vendidos";
                break;
            
            case 'movimientos':
                $data = $this->reporteModel->getMovimientosStock($fecha_inicio, $fecha_fin);
                $titulo = "Movimientos de Stock";
                break;
            
            default:
                $data = $this->reporteModel->getInventarioCompleto();
                $titulo = "Inventario Completo";
        }

        // Si se solicita exportar a PDF
        if (isset($_GET['exportar']) && $_GET['exportar'] == 'pdf') {
            $this->exportarPDF($data, $titulo);
            exit();
        }

        // Si se solicita exportar a Excel
        if (isset($_GET['exportar']) && $_GET['exportar'] == 'excel') {
            $this->exportarExcel($data, $titulo);
            exit();
        }

        // Mostrar en vista (usar la vista existente en viewUsers)
        require_once(__DIR__ . '/../view/viewUsers/resultado_reporte.php');
    }

    private function exportarPDF($data, $titulo) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="reporte_' . date('Y-m-d') . '.pdf"');
        
        echo "PDF Generado: " . $titulo . "\n\n";
        foreach($data as $fila) {
            echo implode(", ", $fila) . "\n";
        }
        exit();
    }

    private function exportarExcel($data, $titulo) {
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="reporte_' . date('Y-m-d') . '.xls"');
        
        echo "<table border='1'>";
        echo "<tr><th colspan='" . count($data[0] ?? []) . "'>$titulo</th></tr>";
        
        if (!empty($data)) {
            // Cabeceras
            echo "<tr>";
            foreach(array_keys($data[0]) as $columna) {
                echo "<th>" . ucfirst($columna) . "</th>";
            }
            echo "</tr>";
            
            // Datos
            foreach($data as $fila) {
                echo "<tr>";
                foreach($fila as $valor) {
                    echo "<td>" . $valor . "</td>";
                }
                echo "</tr>";
            }
        }
        echo "</table>";
        exit();
    }
}
?>