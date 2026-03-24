<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-user-clock"></i> Visitantes
            <small class="text-muted">- Formularios web</small>
        </h2>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-8">
        <form method="GET" class="row g-2">
            <input type="hidden" name="controller" value="visitantes">
            <input type="hidden" name="action" value="index">
            <div class="col-auto">
                <input type="text" name="search" class="form-control" placeholder="Buscar por nombre, email o teléfono" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            </div>
            <div class="col-auto">
                <select name="estado" class="form-control">
                    <option value="">Todos los estados</option>
                    <option value="pendiente" <?php echo (($_GET['estado'] ?? '') == 'pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                    <option value="contactado" <?php echo (($_GET['estado'] ?? '') == 'contactado') ? 'selected' : ''; ?>>Contactado</option>
                    <option value="convertido" <?php echo (($_GET['estado'] ?? '') == 'convertido') ? 'selected' : ''; ?>>Convertido</option>
                    <option value="rechazado" <?php echo (($_GET['estado'] ?? '') == 'rechazado') ? 'selected' : ''; ?>>Rechazado</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filtrar</button>
                <a href="index.php?controller=visitantes&action=index" class="btn btn-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Servicio Interés</th>
                        <th>Estado</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($visitantes)): ?>
                        <?php foreach ($visitantes as $v): ?>
                            <tr>
                                <td><?php echo $v['id']; ?></td>
                                <td><?php echo htmlspecialchars($v['nombre'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($v['email'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($v['telefono'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($v['servicio_interes'] ?? ''); ?></td>
                                <td>
                                    <?php
                                    $badgeClass = [
                                        'pendiente' => 'bg-warning',
                                        'contactado' => 'bg-info',
                                        'convertido' => 'bg-success',
                                        'rechazado' => 'bg-secondary'
                                    ];
                                    $class = $badgeClass[$v['estado']] ?? 'bg-secondary';
                                    ?>
                                    <span class="badge <?php echo $class; ?>"><?php echo ucfirst($v['estado']); ?></span>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($v['fecha_registro'])); ?></td>
                                <td>
                                    <a href="index.php?controller=visitantes&action=ver&id=<?php echo $v['id']; ?>" class="btn btn-sm btn-info" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="index.php?controller=visitantes&action=editar&id=<?php echo $v['id']; ?>" class="btn btn-sm btn-warning" title="Editar estado">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($_SESSION['user_role'] === ROLE_ADMIN): ?>
                                        <a href="index.php?controller=visitantes&action=eliminar&id=<?php echo $v['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este visitante?')" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">No hay visitantes registrados</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Paginación simple -->
        <?php if ($totalPages > 1): ?>
            <nav>
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                            <a class="page-link" href="?controller=visitantes&action=index&search=<?php echo urlencode($filters['search'] ?? ''); ?>&estado=<?php echo urlencode($filters['estado'] ?? ''); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>