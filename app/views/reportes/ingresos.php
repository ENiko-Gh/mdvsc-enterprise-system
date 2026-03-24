<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-dollar-sign"></i> Reporte de Ingresos
        </h2>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <form method="GET" class="row g-2">
            <input type="hidden" name="controller" value="reportes">
            <input type="hidden" name="action" value="ingresos">
            <div class="col-auto">
                <label for="mes" class="col-form-label">Mes:</label>
            </div>
            <div class="col-auto">
                <input type="month" name="mes" id="mes" class="form-control" value="<?php echo htmlspecialchars($mes ?? date('Y-m')); ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary"><i class="fas fa-sync"></i> Actualizar</button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Total Ingresos</div>
            <div class="card-body">
                <h3 class="card-title">$<?php echo number_format($ingresos['total'] ?? 0, 2); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Seguros</div>
            <div class="card-body">
                <h3 class="card-title">$<?php echo number_format($ingresos['seguros'] ?? 0, 2); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info mb-3">
            <div class="card-header">Copagos</div>
            <div class="card-body">
                <h3 class="card-title">$<?php echo number_format($ingresos['copagos'] ?? 0, 2); ?></h3>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>