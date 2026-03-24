<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Vista de Listado de Personal
 */
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-users"></i> Personal
            <small class="text-muted">- Listado general</small>
        </h2>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <form method="GET" class="d-flex">
            <input type="hidden" name="controller" value="personal">
            <input type="hidden" name="action" value="index">
            <input type="text" name="search" class="form-control me-2" placeholder="Buscar por nombre, apellido o código" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="col-md-6 text-end">
        <a href="index.php?controller=personal&action=crear" class="btn btn-success">
            <i class="fas fa-plus"></i> Nuevo Personal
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
                        <th>Teléfono</th>
                        <th>Area Trabajo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($personal)): ?>
                        <?php foreach ($personal as $p): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($p['codigo_personal'] ?? $p['codigo'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars(($p['nombre'] ?? '') . ' ' . ($p['apellido'] ?? '')); ?></td>
                                <td><?php echo htmlspecialchars($p['telefono'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($p['area_trabajo'] ?? ''); ?></td>
                                <td>
                                    <a href="index.php?controller=personal&action=ver&id=<?php echo $p['id_personal'] ?? $p['id'] ?? 0; ?>" class="btn btn-sm btn-info" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="index.php?controller=personal&action=editar&id=<?php echo $p['id_personal'] ?? $p['id'] ?? 0; ?>" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($_SESSION['user_role'] === ROLE_ADMIN): ?>
                                        <a href="index.php?controller=personal&action=eliminar&id=<?php echo $p['id_personal'] ?? $p['id'] ?? 0; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este registro de personal?')" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No hay personal registrado</td>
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