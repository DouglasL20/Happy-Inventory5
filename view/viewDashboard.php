<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Inventario</title>
    <link rel="stylesheet" href="css/dashboard_style.css">
    <link rel="stylesheet" href="css/theme.css">
    <script src="js/theme.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    </head>
<body>
    <section class="stats-section">
        <h2>Estadísticas Generales</h2>
        <article class="stats-grid">
            
            <section class="stat-card">
                <header class="stat-header">
                    <h3>Total Productos</h3>
                </header>
                <p class="stat-number"><?= htmlspecialchars($stats['total_productos'] ?? 0) ?></p>
                <footer class="stat-icon">
                    <i class="fas fa-boxes"></i>
                </footer>
            </section>
            
            <section class="stat-card warning">
                <header class="stat-header">
                    <h3>Stock Bajo</h3>
                </header>
                <p class="stat-number"><?= htmlspecialchars($stats['stock_bajo'] ?? 0) ?></p>
                <footer class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </footer>
            </section>
            
            <section class="stat-card success">
                <header class="stat-header">
                    <h3>Valor Inventario</h3>
                </header>
                <p class="stat-number">$<?= htmlspecialchars(number_format($stats['valor_total_inventario'] ?? 0, 2)) ?></p>
                <footer class="stat-icon">
                    <i class="fas fa-dollar-sign"></i>
                </footer>
            </section>
            
            <section class="stat-card info">
                <header class="stat-header">
                    <h3>Ventas Totales del Mes</h3>
                </header>
                <p class="stat-number">$<?= htmlspecialchars(number_format($stats['ventas_totales_mes'] ?? 0, 2)) ?></p>
                <footer class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </footer>
            </section>

            <section class="stat-card secondary">
                <header class="stat-header">
                    <h3>Unidades Totales en Stock</h3>
                </header>
                <p class="stat-number"><?= htmlspecialchars($stats['unidades_en_stock'] ?? 0) ?></p>
                <footer class="stat-icon">
                    <i class="fas fa-warehouse"></i>
                </footer>
            </section>
            
            <section class="stat-card chart-placeholder">
                <header class="stat-header">
                    <h3>Gráfico de Rendimiento</h3>
                </header>
                <div style="padding: 10px; height: 180px;"> 
                    <canvas id="ventasChart"></canvas> 
                </div>
                <footer class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </footer>
            </section>

        </article>

<?php 
    // Aseguramos que los datos existen antes de intentar mostrarlos
    $reporte = $stats['reporte_estadistico'] ?? null;
    $mes = $stats['mes_reporte'] ?? 'Mes Actual';

    if ($reporte && !empty($reporte['datos_crudos'])): 
?>

<hr>

<section class="stats-analysis-section">
    <h2>📊 Análisis Estadístico de Ventas de Papelería (<?= htmlspecialchars($mes) ?>)</h2>
    
    <div class="analysis-grid">
        
        <div class="metrics-cards">
            <section class="stat-card primary-stat">
                <h3>Venta Diaria Media (Promedio)</h3>
                <p class="stat-number"><?= htmlspecialchars(number_format($reporte['media'], 2)) ?> uds.</p>
                <i class="fas fa-calculator stat-icon-small"></i>
            </section>
            
            <section class="stat-card secondary-stat">
                <h3>Venta Diaria Mediana</h3>
                <p class="stat-number"><?= htmlspecialchars(number_format($reporte['mediana'], 2)) ?> uds.</p>
                <i class="fas fa-chart-bar stat-icon-small"></i>
            </section>
            
            <section class="stat-card warning-stat">
                <h3>Intervalo Modal (Moda)</h3>
                <p class="stat-number"><?= htmlspecialchars($reporte['moda_intervalo']) ?> uds.</p>
                <i class="fas fa-fire stat-icon-small"></i>
            </section>
        </div>

        <div class="histogram-table-container">
            <h3>Distribución de Frecuencias (Tabla)</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Intervalo de Ventas (Uds.)</th>
                        <th>Días de Venta (Frecuencia)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reporte['histograma'] as $clase): ?>
                    <tr>
                        <td><?= htmlspecialchars($clase['intervalo']) ?></td>
                        <td><?= htmlspecialchars($clase['frecuencia']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p class="note">Total de días con ventas: <strong><?= count($reporte['datos_crudos']) ?></strong></p>
        </div>

    </div>
    
    <hr>
    <div class="chart-full-width">
        <h3>📈 Gráfico de Frecuencia de Ventas (Histograma)</h3>
        <div style="height: 300px; padding: 20px;">
            <canvas id="histogramChart"></canvas>
        </div>
    </div>
    </section>

<?php else: ?>
    <hr>
    <section class="stats-analysis-section">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No hay datos de ventas de papelería para el análisis en <?= htmlspecialchars($mes) ?>.
        </div>
    </section>
<?php endif; ?>


    </section>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    
    <script>
        // 1. Obtener los datos de PHP convertidos a JSON
        const chartDataRaw = <?= json_encode($stats['datos_grafico'] ?? []) ?>;

        // 2. Preparar los datos y etiquetas para Chart.js
        const labels = chartDataRaw.map(item => item.mes_anio); // Eje X: Ej. "2025-11"
        const dataValues = chartDataRaw.map(item => parseFloat(item.total_ventas)); // Eje Y: Montos

        const ctx = document.getElementById('ventasChart');

        // 3. Renderizar el gráfico de barras
        if (ctx) { // Se comprueba que el elemento canvas exista
              new Chart(ctx, {
                type: 'bar', 
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Ventas ($)',
                        data: dataValues,
                        backgroundColor: 'rgba(52, 152, 219, 0.7)', 
                        borderColor: 'rgba(41, 128, 185, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false, 
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    </script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Solo intentar dibujar si hay datos de reporte estadístico
        <?php if ($reporte && !empty($reporte['histograma'])): ?>
            
            // 1. OBTENER DATOS DE PHP
            // ----------------------------------------------------------------
            <?php 
                $labels_h = [];
                $data_h = [];
                foreach ($reporte['histograma'] as $clase) {
                    // Labels: "Clase 12 - 25" (Intervalo)
                    $labels_h[] = $clase['intervalo'] . ' Uds.'; 
                    // Data: La frecuencia absoluta
                    $data_h[] = $clase['frecuencia'];
                }
                
                $labels_json_h = json_encode($labels_h);
                $data_json_h = json_encode($data_h);
            ?>
            
            // 2. TRANSFERIR DATOS A JAVASCRIPT
            // ----------------------------------------------------------------
            const histLabels = <?php echo $labels_json_h; ?>;
            const histData = <?php echo $data_json_h; ?>;

            const ctxHist = document.getElementById('histogramChart').getContext('2d');
            
            // 3. CONFIGURACIÓN Y DIBUJO DEL GRÁFICO (Chart.js)
            // ----------------------------------------------------------------
            const histogramChart = new Chart(ctxHist, {
                type: 'bar',
                data: {
                    labels: histLabels,
                    datasets: [{
                        label: 'Frecuencia Absoluta (Días de Venta)',
                        data: histData,
                        backgroundColor: 'rgba(255, 165, 0, 0.7)', // Naranja para diferenciar
                        borderColor: 'rgba(255, 140, 0, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Frecuencia (Número de Días)'
                            },
                            // Mostrar ticks enteros (Importante para frecuencias)
                            ticks: {
                                stepSize: 1 
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Intervalos de Venta (Unidades)'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true
                        },
                        title: {
                            display: false
                        }
                    }
                }
            });
            
        <?php endif; ?>
    });
    </script>
    <br><br><br><br><br><br><br><br>
</body>
</html>