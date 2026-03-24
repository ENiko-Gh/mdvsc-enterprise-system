<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-concierge-bell"></i> Detalle de Servicio
        </h2>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Información del Servicio
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3"><strong>Nombre:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($servicio['nombre'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Tipo:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($servicio['tipo_servicio'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Costo Base:</strong></div>
            <div class="col-md-3">$<?php echo number_format($servicio['costo_base'] ?? 0, 2); ?></div>
            <div class="col-md-3"><strong>Duración:</strong></div>
            <div class="col-md-3"><?php echo $servicio['duracion_minutos'] ?? 0; ?> minutos</div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Capacidad Máxima:</strong></div>
            <div class="col-md-3"><?php echo $servicio['capacidad_maxima'] ?? 1; ?></div>
            <div class="col-md-3"><strong>Requiere Autorización:</strong></div>
            <div class="col-md-3"><?php echo ($servicio['requiere_autorizacion'] ?? 0) ? 'Sí' : 'No'; ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Estado:</strong></div>
            <div class="col-md-3">
                <span class="badge <?php echo ($servicio['estado'] ?? 'activo') === 'activo' ? 'bg-success' : 'bg-secondary'; ?>">
                    <?php echo ucfirst($servicio['estado'] ?? 'activo'); ?>
                </span>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Descripción:</strong></div>
            <div class="col-md-9"><?php echo htmlspecialchars($servicio['descripcion'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Observaciones:</strong></div>
            <div class="col-md-9"><?php echo htmlspecialchars($servicio['observaciones'] ?? ''); ?></div>
        </div>
    </div>
    <div class="card-footer">
        <a href="index.php?controller=servicios&action=editar&id=<?php echo $servicio['id_servicio'] ?? 0; ?>" class="btn btn-warning">Editar</a>
        <a href="index.php?controller=servicios&action=index" class="btn btn-secondary">Volver</a>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>