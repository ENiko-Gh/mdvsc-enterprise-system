<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-users"></i> Reporte de Personal
        </h2>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                Estadísticas Generales
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Total Personal Activos</th>
                        <td><?php echo $estadisticas['total_pacientes'] ?? 0; ?></td>
                    </tr>
                    <tr>
                        <th>Con Discapacidad</th>
                        <td><?php echo $estadisticas['con_discapacidad'] ?? 0; ?></td>
                    </tr>
                    <tr>
                        <th>Tipos de Discapacidad</th>
                        <td><?php echo $estadisticas['tipos_discapacidad'] ?? 0; ?></td>
                    </tr>
                    <tr>
                        <th>Edad Promedio</th>
                        <td><?php echo round($estadisticas['edad_promedio'] ?? 0, 1); ?> años</td>
                    </tr>
                    <tr>
                        <th>Género Masculino</th>
                        <td><?php echo $estadisticas['masculinos'] ?? 0; ?></td>
                    </tr>
                    <tr>
                        <th>Género Femenino</th>
                        <td><?php echo $estadisticas['femeninos'] ?? 0; ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                Gráfico de Género (próximamente)
            </div>
            <div class="card-body text-center">
                <canvas id="chartGenero" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartGenero');
    if (ctx) {
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Masculino', 'Femenino'],
                datasets: [{
                    data: [<?php echo $estadisticas['masculinos'] ?? 0; ?>, <?php echo $estadisticas['femeninos'] ?? 0; ?>],
                    backgroundColor: ['#2c5aa0', '#4a90e2']
                }]
            }
        });
    }
</script>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>