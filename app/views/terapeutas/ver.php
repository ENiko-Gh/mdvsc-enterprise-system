<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-user-md"></i> Detalle de Terapeuta
        </h2>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Información Personal
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3"><strong>Código:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($terapeuta['codigo_terapeuta'] ?? $terapeuta['codigo'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Estado:</strong></div>
            <div class="col-md-3">
                <span class="badge <?php echo ($terapeuta['estado'] ?? 'activo') === 'activo' ? 'bg-success' : 'bg-secondary'; ?>">
                    <?php echo ucfirst($terapeuta['estado'] ?? 'activo'); ?>
                </span>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Nombre:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($terapeuta['nombre'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Apellido:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($terapeuta['apellido'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Especialidad:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($terapeuta['especialidad'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Licencia:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($terapeuta['numero_licencia'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Teléfono:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($terapeuta['telefono'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Email:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($terapeuta['email'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Fecha Contratación:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($terapeuta['fecha_contratacion'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Horario:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($terapeuta['horario_trabajo'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Dirección:</strong></div>
            <div class="col-md-9"><?php echo htmlspecialchars($terapeuta['direccion'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Observaciones:</strong></div>
            <div class="col-md-9"><?php echo htmlspecialchars($terapeuta['observaciones'] ?? ''); ?></div>
        </div>
    </div>
    <div class="card-footer">
        <a href="index.php?controller=terapeutas&action=editar&id=<?php echo $terapeuta['id_terapeuta'] ?? $terapeuta['id'] ?? 0; ?>" class="btn btn-warning">Editar</a>
        <a href="index.php?controller=terapeutas&action=index" class="btn btn-secondary">Volver</a>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>