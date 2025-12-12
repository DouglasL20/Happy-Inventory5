<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Impresiones | Happy Inventory</title>
    
    <link rel="stylesheet" href="css/dashboard_style.css"> 
    <link rel="stylesheet" href="css/theme.css">
    <script src="js/theme.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> 
    
</head>
<body>

    <section class="stats-section">

        <h2>⚙️ Gestión y Configuración de Impresiones</h2>

        <article class="stats-grid">
            
            <section class="stat-card">
                <header class="stat-header">
                    <h3>➕ Registrar Impresiones</h3>
                </header>
                <div style="padding: 10px;">
                    <form method="POST"> 
                        <input type="date" name="fecha_impresion" class="form-control mb-2" value="<?= date('Y-m-d') ?>" required>
                        <input type="number" name="cantidad_impresion" class="form-control mb-2" placeholder="Cantidad de Impresiones" min="1" required>
                        <button type="submit" name="registrar_impresiones" class="btn btn-success w-100">Registrar o Sumar</button>
                    </form>
                </div>
                <footer class="stat-icon" style="background: var(--success-color);">
                    <i class="fas fa-print"></i>
                </footer>
            </section>

            <section class="stat-card warning">
                <header class="stat-header">
                    <h3>💸 Precio Unitario</h3>
                </header>
                <div style="padding: 10px;">
                    <p style="font-size: 1.2em; margin-bottom: 5px;">Precio actual: **$<?= number_format($precioActual, 2) ?>**</p>
                    <form method="POST">
                        <input type="number" step="0.01" name="nuevo_precio_impresion" class="form-control mb-2" placeholder="Nuevo Precio (ej. 0.05)" min="0.01" required>
                        <button type="submit" name="modificar_precio" class="btn btn-warning w-100">Guardar Nuevo Precio</button>
                    </form>
                </div>
                <footer class="stat-icon">
                    <i class="fas fa-coins"></i>
                </footer>
            </section>
            
            <section class="stat-card info" style="grid-column: span 2;">
                <header class="stat-header">
                    <h3>🔎 Filtrar Datos por Rango de Fecha</h3>
                </header>
                <div style="padding: 10px;">
                    <form method="GET" class="form-row align-items-end">
                        <input type="hidden" name="seccion" value="impresiones"> 
                        
                        <div class="col-md-5 mb-2">
                            <label for="fecha_inicio_filtro">Fecha Inicio</label>
                            <input type="date" id="fecha_inicio_filtro" name="fecha_inicio" 
                                class="form-control" value="<?= htmlspecialchars($fecha_inicio) ?>" required>
                        </div>
                        <div class="col-md-5 mb-2">
                            <label for="fecha_fin_filtro">Fecha Fin</label>
                            <input type="date" id="fecha_fin_filtro" name="fecha_fin" 
                                class="form-control" value="<?= htmlspecialchars($fecha_fin) ?>" required>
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

        <h2>📊 Análisis Monetario y Estadístico (<?= $fecha_inicio ?> a <?= $fecha_fin ?>)</h2>

        <article class="stats-grid">
            
            <section class="stat-card success">
                <header class="stat-header">
                    <h3>Dinero Total Generado</h3>
                </header>
                <p class="stat-number">$<?= number_format($dineroTotal, 2) ?></p>
                <footer class="stat-icon">
                    <i class="fas fa-dollar-sign"></i>
                </footer>
            </section>

            <section class="stat-card secondary">
                <header class="stat-header">
                    <h3>Total de Impresiones</h3>
                </header>
                <p class="stat-number"><?= number_format($totalImpresiones) ?> uds.</p>
                <footer class="stat-icon">
                    <i class="fas fa-clone"></i>
                </footer>
            </section>
            
            <section class="stat-card">
                <header class="stat-header">
                    <h3>Media Diaria</h3>
                </header>
                <p class="stat-number"><?= number_format($mediaImpresiones, 2) ?> uds.</p>
                <footer class="stat-icon">
                    <i class="fas fa-calculator"></i>
                </footer>
            </section>

            <section class="stat-card">
                <header class="stat-header">
                    <h3>Mediana Diaria</h3>
                </header>
                <p class="stat-number"><?= number_format($medianaImpresiones, 0) ?> uds.</p>
                <footer class="stat-icon">
                    <i class="fas fa-percent"></i>
                </footer>
            </section>
            
            <section class="stat-card info">
                <header class="stat-header">
                    <h3>Moda (Intervalo)</h3>
                </header>
                <p class="stat-number"><?= htmlspecialchars($modaImpresiones) ?></p>
                <footer class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </footer>
            </section>
        </article>

        <hr>
        
        <section class="stats-analysis-section">
            <h2>📈 Distribución de Frecuencias</h2>
            <div class="analysis-grid">

                <div class="histogram-table-container">
                    <h3>Tabla de Frecuencias (Días)</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Intervalo (Impresiones)</th>
                                <th>Días (Frecuencia Absoluta)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $totalDias = 0;
                                if (empty($frecuencias) || !is_array($frecuencias)) {
                                ?>
                                <tr><td colspan="2">No hay datos de impresiones en el rango seleccionado.</td></tr>
                                <?php 
                                } else { 
                                    foreach ($frecuencias as $fila) {
                                        if (!isset($fila['intervalo']) || !isset($fila['frecuencia'])) {
                                            continue; 
                                        }
                                        $totalDias += $fila['frecuencia'];
                                    ?>
                                    <tr>
                                        <td><?= $fila['intervalo'] ?></td> 
                                        <td><?= $fila['frecuencia'] ?></td>
                                    </tr>
                                    <?php 
                                    } 
                                    ?>
                                    <tr class="table-dark">
                                        <td>**TOTAL DE DÍAS ANALIZADOS**</td>
                                        <td>**<?= number_format($totalDias) ?>**</td>
                                    </tr>
                                <?php 
                                } 
                                ?>
                        </tbody>
                    </table>
                    <p class="note">Analizando un total de días con impresiones: **<?= number_format($totalDias) ?>**</p>
                </div>

                <div class="chart-full-width" style="grid-column: 1 / 3; margin-top: 20px;">
                    <h3>Gráfico de Frecuencia de Impresiones (Histograma)</h3>
                    <div style="height: 350px; padding: 10px;">
                        <canvas id="impresionesHistograma"></canvas>
                    </div>
                </div>

            </div>
        </section>

    </section> 
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const datosFrecuencias = <?= json_encode($frecuencias ?? []); ?>; 
        
        if (datosFrecuencias.length > 0) {
            const labels = datosFrecuencias.map(item => item.intervalo);
            const data = datosFrecuencias.map(item => item.frecuencia);

            const ctx = document.getElementById('impresionesHistograma').getContext('2d');
            
            new Chart(ctx, {
                type: 'bar', 
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Días (Frecuencia)',
                        data: data,
                        backgroundColor: 'rgba(54, 162, 235, 0.7)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1,
                        barPercentage: 1.0, 
                        categoryPercentage: 1.0 
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false, // Importante para manejar la altura definida en el CSS/DIV
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Intervalos de Impresiones Diarias'
                            },
                            grid: {
                                offset: false 
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Número de Días'
                            },
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1 
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
    });
    </script>
<br><br><br><br><br><br><br><br><br>
</body>
</html>