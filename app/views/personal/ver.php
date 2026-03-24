<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-users"></i> Detalle de Personal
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
            <div class="col-md-3"><?php echo htmlspecialchars($personal['codigo_personal'] ?? $personal['codigo'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Estado:</strong></div>
            <div class="col-md-3">
                <span class="badge <?php echo ($personal['estado_personal'] ?? 'activo') === 'activo' ? 'bg-success' : 'bg-secondary'; ?>">
                    <?php echo ucfirst($personal['estado_personal'] ?? 'activo'); ?>
                </span>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Nombre:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($personal['nombre'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Apellido:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($personal['apellido'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Fecha Nacimiento:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($personal['fecha_nacimiento'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Edad:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($personal['edad'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Género:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($personal['genero'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Teléfono:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($personal['telefono'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Email:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($personal['email'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Dirección:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($personal['direccion'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Area Trabajo:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($personal['tipo_discapacidad'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Diagnóstico:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($personal['diagnostico_principal'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Contacto Emergencia:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($personal['contacto_emergencia'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Tel. Emergencia:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($personal['telefono_emergencia'] ?? ''); ?></div>
        </div>
    </div>
    <div class="card-footer">
        <a href="index.php?controller=personal&action=editar&id=<?php echo $personal['id_personal'] ?? $personal['id'] ?? 0; ?>" class="btn btn-warning">Editar</a>
        <a href="index.php?controller=personal&action=historial&id=<?php echo $personal['id_personal'] ?? $personal['id'] ?? 0; ?>" class="btn btn-info">Historial</a>
        <a href="index.php?controller=personal&action=index" class="btn btn-secondary">Volver</a>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>