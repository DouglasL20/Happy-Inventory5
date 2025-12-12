<?php
// view/viewReportes/resultado_reporte.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo); ?> - Reportes</title>
    <link rel="stylesheet" href="/Happy Inventory3/css/reportes.css">
    <link rel="stylesheet" href="/Happy Inventory3/css/responsive.css">
</head>
<body>
    <main class="container">
        <header class="page-header">
            <h1><span class="icon-chart"></span> <?php echo htmlspecialchars($titulo); ?></h1>
            <a href="view/viewUsers/informes.php" class="btn-back">
                <span class="icon-arrow-left"></span> Volver a Reportes
            </a>
        </header>

        <section class="report-results">
            <header class="results-header">
                <h2>Resultados del Reporte</h2>
                <p>Generado el: <?php echo date('d/m/Y H:i:s'); ?></p>
                
                <?php
                    // Mostrar opción de exportar a Excel solo para inventario completo y stock bajo
                    $tipo = $_GET['tipo'] ?? 'inventario';
                    if (in_array($tipo, ['inventario', 'stock-bajo'])) {
                        // Construir la query preservando parámetros existentes (fecha_inicio/fecha_fin si están)
                        $query = $_GET;
                        $query['action'] = 'generarReporte';
                        $query['exportar'] = 'excel';
                        $url = 'informes.php?' . http_build_query($query);
                ?>
                <nav class="export-actions">
                    <a href="<?php echo htmlspecialchars($url); ?>" class="btn-export excel">
                        <span class="icon-excel"></span> Exportar Excel
                    </a>
                </nav>
                <?php
                    }
                ?>
            </header>

            <article class="results-table">
                <?php if (!empty($data)): ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <?php foreach(array_keys($data[0]) as $columna): ?>
                                        <th><?php echo ucfirst(str_replace('_', ' ', $columna)); ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($data as $fila): ?>
                                    <tr>
                                        <?php foreach($fila as $valor): ?>
                                            <td><?php echo htmlspecialchars($valor); ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <footer class="results-summary">
                        <p>Total de registros: <strong><?php echo count($data); ?></strong></p>
                    </footer>
                <?php else: ?>
                    <section class="no-data">
                        <span class="icon-inbox"></span>
                        <h3>No hay datos para mostrar</h3>
                        <p>No se encontraron registros para el reporte seleccionado.</p>
                    </section>
                <?php endif; ?>
            </article>
        </section>
    </main>
   <br><br><br><br><br><br><br><br><br><br><br>br
   <br><br><br>
</body>
</html>