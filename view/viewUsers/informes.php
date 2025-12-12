<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
  
}


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - Sistema de Inventario</title>
    <link rel="stylesheet" href="/Happy Inventory3/css/reportes.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
     <link rel="stylesheet" href="/Happy Inventory3/css/responsive.css">
</head>
<body>
    <main class="container">
        <header class="page-header">
            <h1><i></i> Sistema de Reportes</h1>
        </header>
        
        
              

        <!-- Formulario de Reportes -->
        <section class="report-form-section">
            <header class="section-header">
                <h2>Generar Reporte Personalizado</h2>
            </header>
            
            <article class="form-container">
                <form action="../../informes.php" method="GET">
                    <input type="hidden" name="action" value="generarReporte">

                    <section class="form-group">
                        <label for="tipo_reporte">Tipo de Reporte:</label>
                        <select name="tipo" id="tipo_reporte" required>
                            <option value="inventario">Inventario Completo</option>
                            <option value="stock-bajo">Stock Bajo</option>
                            <option value="mas-vendidos">Productos Más Vendidos</option>
                            <option value="movimientos">Movimientos de Stock</option>
                        </select>
                    </section>

                    <section class="date-range-section" id="dateRangeSection" style="display: none;">
                        <div class="row">
                            <div class="col col-50">
                                <div class="form-group">
                                    <label for="fecha_inicio">Fecha Inicio:</label>
                                    <input type="date" name="fecha_inicio" id="fecha_inicio">
                                </div>
                            </div>
                            <div class="col col-50">
                                <div class="form-group">
                                    <label for="fecha_fin">Fecha Fin:</label>
                                    <input type="date" name="fecha_fin" id="fecha_fin">
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="form-group">
                        <label>Formato de Salida:</label>
                        <section class="format-options">
                            <label>
                                <input type="radio" name="exportar" value="" checked> Ver en navegador
                            </label>

                        </section>
                    </section>

                    <footer class="form-footer">
                        <button type="submit" class="btn-generar">
                            <i class="fas fa-download"></i> Generar Reporte
                        </button>
                    </footer>
                </form>
            </article>
        </section>


    </main>

    <script>
        // Mostrar/Ocultar rango de fechas según el tipo de reporte
        document.getElementById('tipo_reporte').addEventListener('change', function() {
            const dateRangeSection = document.getElementById('dateRangeSection');
            if (this.value === 'mas-vendidos' || this.value === 'movimientos') {
                dateRangeSection.style.display = 'block';
            } else {
                dateRangeSection.style.display = 'none';
            }
        });
    </script>
    <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
</body>
</html>