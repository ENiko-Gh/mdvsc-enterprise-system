<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-calendar-check"></i> Reporte de Citas
        </h2>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-8">
        <form method="GET" class="row g-2">
            <input type="hidden" name="controller" value="reportes">
            <input type="hidden" name="action" value="citas">
            <div class="col-auto">
                <label for="fecha_inicio" class="col-form-label">Desde:</label>
            </div>
            <div class="col-auto">
                <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="<?php echo htmlspecialchars($fecha_inicio ?? date('Y-m-01')); ?>">
            </div>
            <div class="col-auto">
                <label for="fecha_fin" class="col-form-label">Hasta:</label>
            </div>
            <div class="col-auto">
                <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="<?php echo htmlspecialchars($fecha_fin ?? date('Y-m-t')); ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary"><i class="fas fa-sync"></i> Actualizar</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Total Citas</th>
                        <th>Completadas</th>
                        <th>Canceladas</th>
                        <th>Inasistencias</th>
                        <th>Ingresos Totales</th>
                        <th>Ingresos Cobrados</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($reporte)): ?>
                        <?php foreach ($reporte as $r): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($r['fecha'])); ?></td>
                                <td><?php echo $r['total_citas'] ?? 0; ?></td>
                                <td><?php echo $r['completadas'] ?? 0; ?></td>
                                <td><?php echo $r['canceladas'] ?? 0; ?></td>
                                <td><?php echo $r['inasistencias'] ?? 0; ?></td>
                                <td>$<?php echo number_format($r['ingresos_totales'] ?? 0, 2); ?></td>
                                <td>$<?php echo number_format($r['ingresos_cobrados'] ?? 0, 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">No hay datos para el período seleccionado</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>