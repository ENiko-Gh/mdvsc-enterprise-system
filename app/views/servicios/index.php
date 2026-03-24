<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-concierge-bell"></i> Servicios
            <small class="text-muted">- Listado general</small>
        </h2>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <form method="GET" class="d-flex">
            <input type="hidden" name="controller" value="servicios">
            <input type="hidden" name="action" value="index">
            <input type="text" name="search" class="form-control me-2" placeholder="Buscar por nombre" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="col-md-6 text-end">
        <a href="index.php?controller=servicios&action=crear" class="btn btn-success">
            <i class="fas fa-plus"></i> Nuevo Servicio
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Costo Base</th>
                        <th>Duración (min)</th>
                        <th>Inscripciones Activas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($servicios)): ?>
                        <?php foreach ($servicios as $s): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($s['nombre'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($s['tipo_servicio'] ?? ''); ?></td>
                                <td>$<?php echo number_format($s['costo_base'] ?? 0, 2); ?></td>
                                <td><?php echo $s['duracion_minutos'] ?? 0; ?></td>
                                <td><?php echo $s['inscripciones_activas'] ?? 0; ?></td>
                                <td>
                                    <a href="index.php?controller=servicios&action=ver&id=<?php echo $s['id_servicio'] ?? 0; ?>" class="btn btn-sm btn-info" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="index.php?controller=servicios&action=editar&id=<?php echo $s['id_servicio'] ?? 0; ?>" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($_SESSION['user_role'] === ROLE_ADMIN): ?>
                                        <a href="index.php?controller=servicios&action=eliminar&id=<?php echo $s['id_servicio'] ?? 0; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este servicio?')" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No hay servicios registrados</td>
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