<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-calendar-alt"></i> Detalle de Cita
        </h2>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Información de la Cita
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3"><strong>Código:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($cita['codigo_cita'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Estado:</strong></div>
            <div class="col-md-3">
                <span class="badge <?php
                                    $class = match ($cita['estado_cita'] ?? 'programada') {
                                        'completada' => 'bg-success',
                                        'cancelada' => 'bg-danger',
                                        'confirmada' => 'bg-primary',
                                        'en_progreso' => 'bg-info',
                                        default => 'bg-secondary'
                                    };
                                    echo $class;
                                    ?>"><?php echo ucfirst($cita['estado_cita'] ?? 'programada'); ?></span>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Personal:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($cita['paciente_nombre'] ?? $cita['Personal'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Terapeuta:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($cita['terapeuta_nombre'] ?? $cita['terapeuta'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Servicio:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($cita['servicio_nombre'] ?? $cita['servicio'] ?? ''); ?></div>
            <div class="col-md-3"><strong>Costo Sesión:</strong></div>
            <div class="col-md-3">$<?php echo number_format($cita['costo_sesion'] ?? 0, 2); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Fecha:</strong></div>
            <div class="col-md-3"><?php echo date('d/m/Y', strtotime($cita['fecha_cita'] ?? 'now')); ?></div>
            <div class="col-md-3"><strong>Hora:</strong></div>
            <div class="col-md-3"><?php echo date('H:i', strtotime($cita['hora_inicio'] ?? 'now')); ?> - <?php echo date('H:i', strtotime($cita['hora_fin'] ?? 'now')); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Modalidad:</strong></div>
            <div class="col-md-3"><?php echo htmlspecialchars($cita['modalidad'] ?? 'Presencial'); ?></div>
            <div class="col-md-3"><strong>Pago:</strong></div>
            <div class="col-md-3">
                <?php if ($cita['pago_realizado'] ?? 0): ?>
                    <span class="badge bg-success">Pagado (<?php echo $cita['metodo_pago'] ?? 'N/A'; ?>)</span>
                <?php else: ?>
                    <span class="badge bg-warning">Pendiente</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Motivo:</strong></div>
            <div class="col-md-9"><?php echo htmlspecialchars($cita['motivo_consulta'] ?? ''); ?></div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Observaciones:</strong></div>
            <div class="col-md-9"><?php echo htmlspecialchars($cita['observaciones'] ?? ''); ?></div>
        </div>
    </div>
    <div class="card-footer">
        <a href="index.php?controller=citas&action=editar&id=<?php echo $cita['id_cita'] ?? 0; ?>" class="btn btn-warning">Editar</a>
        <?php if (in_array($cita['estado_cita'] ?? '', ['programada', 'confirmada'])): ?>
            <a href="index.php?controller=citas&action=cancelar&id=<?php echo $cita['id_cita'] ?? 0; ?>" class="btn btn-danger" onclick="return confirm('¿Cancelar esta cita?')">Cancelar</a>
        <?php endif; ?>
        <a href="index.php?controller=citas&action=index" class="btn btn-secondary">Volver</a>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>