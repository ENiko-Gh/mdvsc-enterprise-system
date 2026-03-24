<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-calendar-alt"></i> Citas
            <small class="text-muted">- Listado general</small>
        </h2>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-8">
        <form method="GET" class="row g-2">
            <input type="hidden" name="controller" value="citas">
            <input type="hidden" name="action" value="index">
            <div class="col-auto">
                <label for="fecha" class="col-form-label">Fecha:</label>
            </div>
            <div class="col-auto">
                <input type="date" name="fecha" id="fecha" class="form-control" value="<?php echo htmlspecialchars($fecha ?? date('Y-m-d')); ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filtrar</button>
            </div>
        </form>
    </div>
    <div class="col-md-4 text-end">
        <a href="index.php?controller=citas&action=crear" class="btn btn-success">
            <i class="fas fa-plus"></i> Nueva Cita
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Hora</th>
                        <th>Personal</th>
                        <th>Terapeuta</th>
                        <th>Servicio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($citas)): ?>
                        <?php foreach ($citas as $c): ?>
                            <tr>
                                <td><?php echo date('H:i', strtotime($c['hora_inicio'] ?? 'now')); ?> - <?php echo date('H:i', strtotime($c['hora_fin'] ?? 'now')); ?></td>
                                <td><?php echo htmlspecialchars($c['Personal'] ?? $c['paciente_nombre'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($c['terapeuta'] ?? $c['terapeuta_nombre'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($c['servicio'] ?? $c['servicio_nombre'] ?? ''); ?></td>
                                <td>
                                    <?php
                                    $badgeClass = [
                                        'programada' => 'bg-secondary',
                                        'confirmada' => 'bg-primary',
                                        'en_progreso' => 'bg-info',
                                        'completada' => 'bg-success',
                                        'cancelada' => 'bg-danger',
                                        'no_asistio' => 'bg-dark'
                                    ];
                                    $class = $badgeClass[$c['estado_cita'] ?? 'programada'] ?? 'bg-secondary';
                                    ?>
                                    <span class="badge <?php echo $class; ?>"><?php echo ucfirst($c['estado_cita'] ?? 'programada'); ?></span>
                                </td>
                                <td>
                                    <a href="index.php?controller=citas&action=ver&id=<?php echo $c['id_cita'] ?? 0; ?>" class="btn btn-sm btn-info" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="index.php?controller=citas&action=editar&id=<?php echo $c['id_cita'] ?? 0; ?>" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($_SESSION['user_role'] === ROLE_ADMIN): ?>
                                        <a href="index.php?controller=citas&action=eliminar&id=<?php echo $c['id_cita'] ?? 0; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta cita?')" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No hay citas para la fecha seleccionada</td>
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