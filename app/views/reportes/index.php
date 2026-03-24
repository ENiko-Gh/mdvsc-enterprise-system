<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-chart-line"></i> Reportes
            <small class="text-muted">- Panel de reportes</small>
        </h2>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Reporte de Citas</h5>
                <p class="card-text">Visualiza las citas por período, con estadísticas de asistencia.</p>
                <a href="index.php?controller=reportes&action=citas" class="btn btn-primary">Ver Reporte</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-dollar-sign fa-3x text-success mb-3"></i>
                <h5 class="card-title">Reporte de Ingresos</h5>
                <p class="card-text">Análisis de ingresos por mes, con desglose por seguros y copagos.</p>
                <a href="index.php?controller=reportes&action=ingresos" class="btn btn-success">Ver Reporte</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-users fa-3x text-info mb-3"></i>
                <h5 class="card-title">Reporte de Pacientes</h5>
                <p class="card-text">Estadísticas demográficas y de discapacidades.</p>
                <a href="index.php?controller=reportes&action=pacientes" class="btn btn-info">Ver Reporte</a>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>