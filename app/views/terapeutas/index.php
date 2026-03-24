<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-user-md"></i> Terapeutas
            <small class="text-muted">- Listado general</small>
        </h2>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <form method="GET" class="d-flex">
            <input type="hidden" name="controller" value="terapeutas">
            <input type="hidden" name="action" value="index">
            <input type="text" name="search" class="form-control me-2" placeholder="Buscar por nombre, apellido o especialidad" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="col-md-6 text-end">
        <a href="index.php?controller=terapeutas&action=crear" class="btn btn-success">
            <i class="fas fa-plus"></i> Nuevo Terapeuta
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre Completo</th>
                        <th>Especialidad</th>
                        <th>Teléfono</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($terapeutas)): ?>
                        <?php foreach ($terapeutas as $t): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($t['codigo_terapeuta'] ?? $t['codigo'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars(($t['nombre'] ?? '') . ' ' . ($t['apellido'] ?? '')); ?></td>
                                <td><?php echo htmlspecialchars($t['especialidad'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($t['telefono'] ?? ''); ?></td>
                                <td>
                                    <a href="index.php?controller=terapeutas&action=ver&id=<?php echo $t['id_terapeuta'] ?? $t['id'] ?? 0; ?>" class="btn btn-sm btn-info" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="index.php?controller=terapeutas&action=editar&id=<?php echo $t['id_terapeuta'] ?? $t['id'] ?? 0; ?>" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($_SESSION['user_role'] === ROLE_ADMIN): ?>
                                        <a href="index.php?controller=terapeutas&action=eliminar&id=<?php echo $t['id_terapeuta'] ?? $t['id'] ?? 0; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este terapeuta?')" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No hay terapeutas registrados</td>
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