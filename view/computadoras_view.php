<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Uso de Computadoras | Happy Inventory</title>
    
    <link rel="stylesheet" href="css/dashboard_style.css"> 
    <link rel="stylesheet" href="css/theme.css">
    <script src="js/theme.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> 
    
</head>
<body>

    <section class="stats-section">

        <h2>💻 Gestión y Configuración de Uso de Computadoras</h2>

        <article class="stats-grid">
            
            <section class="stat-card">
                <header class="stat-header">
                    <h3>➕ Registrar Horas de Uso</h3>
                </header>
                <div style="padding: 10px;">
                    <form method="POST"> 
                        <input type="date" name="fecha_uso" class="form-control mb-2" value="<?= date('Y-m-d') ?>" required>
                        <input type="number" step="0.1" name="cantidad_horas" class="form-control mb-2" placeholder="Cantidad de Horas (ej. 1.5)" min="0.1" required>
                        <button type="submit" name="registrar_uso" class="btn btn-success w-100">Registrar o Sumar Horas</button>
                    </form>
                </div>
                <footer class="stat-icon" style="background: none;">
                    <i class="fas fa-clock" style="color: var(--color-success);"></i>
                </footer>
            </section>

            <section class="stat-card warning">
                <header class="stat-header">
                    <h3> Precio por Hora</h3>
                </header>
                <div style="padding: 10px;">
                    <p style="font-size: 1.2em; margin-bottom: 5px;">Precio actual: **$<?= number_format($precioActual ?? 0, 2) ?>**</p>
                    <form method="POST">
                        <input type="number" step="0.01" name="nuevo_precio_hora" class="form-control mb-2" placeholder="Nuevo Precio (ej. 0.50)" min="0.01" required>
                        <button type="submit" name="modificar_precio_hora" class="btn btn-warning w-100">Guardar Nuevo Precio</button>
                    </form>
                </div>
                <footer class="stat-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </footer>
            </section>
            
            <section class="stat-card info" style="grid-column: span 2;">
                <header class="stat-header">
                    <h3> Filtrar Datos por Rango de Fecha</h3>
                </header>
                <div style="padding: 10px;">
                    <form method="GET" class="form-row align-items-end">
                        <input type="hidden" name="seccion" value="computadoras"> 
                        
                        <div class="col-md-5 mb-2">
                            <label for="fecha_inicio_filtro">Fecha Inicio</label>
                            <input type="date" id="fecha_inicio_filtro" name="fecha_inicio" 
                                class="form-control" value="<?= htmlspecialchars($fecha_inicio ?? date('Y-m-01')) ?>" required>
                        </div>
                        <div class="col-md-5 mb-2">
                            <label for="fecha_fin_filtro">Fecha Fin</label>
                            <input type="date" id="fecha_fin_filtro" name="fecha_fin" 
                                class="form-control" value="<?= htmlspecialchars($fecha_fin ?? date('Y-m-d')) ?>" required>
                        </div>
                        <div class="col-md-2 mb-2">
                            <button type="submit" class="btn btn-info w-100">Aplicar Filtro</button>
                        </div>
                    </form>
                </div>
                <footer class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </footer>
            </section>
        </article>
        
        <hr>

        <h2>📊 Análisis de Uso de Computadoras (<?= $fecha_inicio ?? 'N/A' ?> a <?= $fecha_fin ?? 'N/A' ?>)</h2>

        <article class="stats-grid">
            
            <section class="stat-card success">
                <header class="stat-header">
                    <h3>Dinero Total Generado</h3>
                </header>
                <p class="stat-number">$<?= number_format($dineroTotal ?? 0, 2) ?></p>
                <footer class="stat-icon">
                    <i class="fas fa-dollar-sign"></i>
                </footer>
            </section>

            <section class="stat-card secondary">
                <header class="stat-header">
                    <h3>Total de Horas Registradas</h3>
                </header>
                <p class="stat-number"><?= number_format($totalHoras ?? 0, 1) ?> hrs.</p>
                <footer class="stat-icon">
                    <i class="fas fa-laptop-code"></i>
                </footer>
            </section>
            
            <section class="stat-card">
                <header class="stat-header">
                    <h3>Media de Uso Diario</h3>
                </header>
                <p class="stat-number"><?= number_format($mediaHoras ?? 0, 1) ?> hrs.</p>
                <footer class="stat-icon">
                    <i class="fas fa-calculator"></i>
                </footer>
            </section>

            <section class="stat-card">
                <header class="stat-header">
                    <h3>Mediana de Uso Diario</h3>
                </header>
                <p class="stat-number"><?= number_format($medianaHoras ?? 0, 1) ?> hrs.</p>
                <footer class="stat-icon">
                    <i class="fas fa-percent"></i>
                </footer>
            </section>
            
            <section class="stat-card info">
                <header class="stat-header">
                    <h3>Intervalo Modal (Moda)</h3>
                </header>
                <p class="stat-number"><?= htmlspecialchars($modaHoras ?? 'N/A') ?></p>
                <footer class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </footer>
            </section>
        </article>

        <hr>
        
        <section class="stats-analysis-section">
            <h2>📈 Distribución de Frecuencias (Días analizados: <?= $diasAnalizados ?? 0 ?>)</h2>
            <div class="analysis-grid" style="grid-template-columns: 1fr;">

                <div class="histogram-table-container">
                    <h3>Tabla de Frecuencias de Horas de Uso</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Clase (Horas de Uso Diarias) </th>
                                <th>Días (Frecuencia Absoluta)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $totalDiasTabla = 0;
                                if (empty($frecuencias) || !is_array($frecuencias)): ?>
                                <tr><td colspan="2">No hay datos de uso en el rango seleccionado.</td></tr>
                            <?php else: 
                                foreach ($frecuencias as $fila): 
                                    $totalDiasTabla += $fila['frecuencia'];
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($fila['intervalo']) ?></td> 
                                    <td><?= number_format($fila['frecuencia']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="table-dark">
                                <td>**TOTAL DE DÍAS EN RANGOS**</td>
                                <td>**<?= number_format($totalDiasTabla) ?>**</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="chart-full-width" style="margin-top: 20px;">
                    <h3>Gráfico de Frecuencia de Horas de Uso</h3>
                    <div style="height: 350px; padding: 10px;">
                        <canvas id="usoComputadorasHistograma"></canvas>
                    </div>
                </div>

            </div>
        </section>

    </section> 
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Aseguramos que $frecuencias esté definida, incluso si está vacía
        const datosFrecuencias = <?= json_encode($frecuencias ?? []); ?>; 
        
        if (datosFrecuencias.length > 0) {
            const labels = datosFrecuencias.map(item => item.intervalo);
            const data = datosFrecuencias.map(item => item.frecuencia);

            const ctx = document.getElementById('usoComputadorasHistograma').getContext('2d');
            
            new Chart(ctx, {
                type: 'bar', 
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Días (Frecuencia)',
                        data: data,
                        backgroundColor: 'rgba(92, 107, 192, 0.8)', // Usando un color primario azul/morado
                        borderColor: 'rgba(92, 107, 192, 1)',
                        borderWidth: 1,
                        // Configuración para simular un histograma (barras pegadas)
                        barPercentage: 1.0, 
                        categoryPercentage: 1.0 
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false, 
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Clase (Horas de Uso Diarias)'
                            },
                            grid: { offset: false }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Número de Días'
                            },
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        }
    });
    </script>

</body>
</html>