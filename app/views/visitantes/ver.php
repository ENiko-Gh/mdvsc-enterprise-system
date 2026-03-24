<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-user-clock"></i> Detalle de Visitante
        </h2>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Información del contacto
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3"><strong>ID:</strong></div>
            <div class="col-md-3"><?php echo $visitante['id']; ?></div>
            <div class="col-md-3"><strong>Estado:</strong></div>
            <div class="col-md-3">
                <span class="badge <?php
                                    $class = match ($visitante['estado']) {
                                        'pendiente' => 'bg-warning',
                                        'contactado' => 'bg-info',
                                        'convertido' => 'bg-success',
                                        default => 'bg-secondary'
                                    };
                                    echo $class;
                                    ?>"><?php echo ucfirst($visitante['estado']); ?></span>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Nombre:</strong></div>
            <div class="col-md-9"><?php echo htmlspecialchars($visitante['nombre']); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Email:</strong></div>
            <div class="col-md-9"><?php echo htmlspecialchars($visitante['email']); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Teléfono:</strong></div>
            <div class="col-md-9"><?php echo htmlspecialchars($visitante['telefono']); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Servicio de interés:</strong></div>
            <div class="col-md-9"><?php echo htmlspecialchars($visitante['servicio_interes'] ?? 'No especificado'); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Mensaje:</strong></div>
            <div class="col-md-9">
                <div class="border p-2 bg-light"><?php echo nl2br(htmlspecialchars($visitante['mensaje'])); ?></div>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Idioma:</strong></div>
            <div class="col-md-3"><?php echo strtoupper($visitante['idioma'] ?? 'es'); ?></div>
            <div class="col-md-3"><strong>Aceptó privacidad:</strong></div>
            <div class="col-md-3"><?php echo $visitante['acepto_privacidad'] ? 'Sí' : 'No'; ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>IP:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($visitante['ip_address'] ?? ''); ?></div>
            <div class="col-md-3"><strong>User Agent:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($visitante['user_agent'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Fecha registro:</strong></div>
            <div class="col-md-3"><?php echo date('d/m/Y H:i:s', strtotime($visitante['fecha_registro'])); ?></div>
            <div class="col-md-3"><strong>Última actualización:</strong></div>
            <div class="col-md-3"><?php echo $visitante['fecha_actualizacion'] ? date('d/m/Y H:i:s', strtotime($visitante['fecha_actualizacion'])) : ''; ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Notas internas:</strong></div>
            <div class="col-md-9">
                <div class="border p-2 bg-light"><?php echo nl2br(htmlspecialchars($visitante['notas_internas'] ?? 'Sin notas')); ?></div>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <a href="index.php?controller=visitantes&action=editar&id=<?php echo $visitante['id']; ?>" class="btn btn-warning">Editar estado / notas</a>
        <a href="index.php?controller=visitantes&action=index" class="btn btn-secondary">Volver</a>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>