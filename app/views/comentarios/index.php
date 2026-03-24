<?php

/**
 * Vista: Gestión de Comentarios del Landing
 * Ruta: app/views/comentarios/index.php
 */
ob_start();
?>

<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['flash_success'];
                                                unset($_SESSION['flash_success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="fas fa-comments me-2"></i>Comentarios del Sitio Web</h1>
        <small class="text-muted">Gestiona los comentarios publicados en el landing</small>
    </div>
    <a href="<?php echo APP_URL; ?>/public/landing.php#comentarios" target="_blank"
        class="btn btn-outline-primary btn-sm">
        <i class="fas fa-external-link-alt me-1"></i>Ver en el sitio
    </a>
</div>

<!-- Estadísticas -->
<?php if (!empty($stats)): ?>
    <div class="row mb-4">
        <?php
        $cards = [
            ['label' => 'Total',      'val' => $stats['total'],           'icon' => 'fa-comments',    'color' => 'primary'],
            ['label' => 'Activos',    'val' => $stats['activos'],         'icon' => 'fa-eye',          'color' => 'success'],
            ['label' => 'Ocultos',    'val' => $stats['inactivos'],       'icon' => 'fa-eye-slash',    'color' => 'secondary'],
            ['label' => 'Verificados', 'val' => $stats['verificados'],     'icon' => 'fa-check-circle', 'color' => 'info'],
            ['label' => 'Promedio ★', 'val' => $stats['promedio_rating'], 'icon' => 'fa-star',         'color' => 'warning'],
            ['label' => 'Total Likes', 'val' => $stats['total_likes'],     'icon' => 'fa-heart',        'color' => 'danger'],
        ];
        foreach ($cards as $c): ?>
            <div class="col-6 col-md-2 mb-3">
                <div class="stat-card card text-center">
                    <div class="stat-icon text-<?php echo $c['color']; ?>">
                        <i class="fas <?php echo $c['icon']; ?>"></i>
                    </div>
                    <div class="stat-value"><?php echo $c['val'] ?? 0; ?></div>
                    <div class="stat-label"><?php echo $c['label']; ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Filtros -->
<div class="card mb-3">
    <div class="card-body py-2">
        <div class="d-flex gap-2 flex-wrap">
            <?php
            $filtros = [
                'todos'      => ['label' => 'Todos',      'icon' => 'fa-list'],
                'activos'    => ['label' => 'Activos',    'icon' => 'fa-eye'],
                'inactivos'  => ['label' => 'Ocultos',    'icon' => 'fa-eye-slash'],
                'verificados' => ['label' => 'Verificados', 'icon' => 'fa-check-circle'],
            ];
            foreach ($filtros as $key => $f):
                $activo = ($filtro === $key) ? 'btn-primary' : 'btn-outline-secondary';
            ?>
                <a href="?controller=comentarios&action=index&filtro=<?php echo $key; ?>"
                    class="btn btn-sm <?php echo $activo; ?>">
                    <i class="fas <?php echo $f['icon']; ?> me-1"></i><?php echo $f['label']; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Tabla de comentarios -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list me-2"></i>
        Comentarios
        <span class="badge bg-light text-dark ms-2"><?php echo count($comentarios); ?></span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($comentarios)): ?>
            <div class="text-center text-muted py-5">
                <i class="fas fa-comments fa-3x mb-3 d-block opacity-25"></i>
                No hay comentarios con este filtro.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table id="tablaComentarios" class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Autor</th>
                            <th>Comentario</th>
                            <th>Rating</th>
                            <th>Likes</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($comentarios as $c): ?>
                            <tr id="fila-<?php echo $c['id']; ?>">
                                <td><small class="text-muted"><?php echo $c['id']; ?></small></td>
                                <td>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($c['nombre']); ?></div>
                                    <?php if ($c['email']): ?>
                                        <small class="text-muted"><?php echo htmlspecialchars($c['email']); ?></small>
                                    <?php endif; ?>
                                    <?php if ($c['verificado']): ?>
                                        <br><span class="badge bg-info" style="font-size:.65rem;">
                                            <i class="fas fa-check me-1"></i>Verificado
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td style="max-width:300px;">
                                    <span class="d-block text-truncate" style="max-width:280px;"
                                        title="<?php echo htmlspecialchars($c['comentario']); ?>">
                                        <?php echo htmlspecialchars($c['comentario']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo $i <= $c['calificacion'] ? 'text-warning' : 'text-muted opacity-25'; ?>"
                                            style="font-size:.8rem;"></i>
                                    <?php endfor; ?>
                                </td>
                                <td><span class="badge bg-danger"><i class="fas fa-heart me-1"></i><?php echo $c['likes']; ?></span></td>
                                <td>
                                    <?php if ($c['activo']): ?>
                                        <span class="badge bg-success">Visible</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Oculto</span>
                                    <?php endif; ?>
                                </td>
                                <td><small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($c['created_at'])); ?></small></td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-center">
                                        <?php if (!$c['activo']): ?>
                                            <button class="btn btn-sm btn-outline-success" title="Aprobar"
                                                onclick="accion(<?php echo $c['id']; ?>,'aprobar')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-outline-secondary" title="Ocultar"
                                                onclick="accion(<?php echo $c['id']; ?>,'desactivar')">
                                                <i class="fas fa-eye-slash"></i>
                                            </button>
                                        <?php endif; ?>

                                        <?php if (!$c['verificado']): ?>
                                            <button class="btn btn-sm btn-outline-info" title="Verificar"
                                                onclick="accion(<?php echo $c['id']; ?>,'verificar')">
                                                <i class="fas fa-check-circle"></i>
                                            </button>
                                        <?php endif; ?>

                                        <button class="btn btn-sm btn-outline-danger" title="Eliminar"
                                            onclick="eliminar(<?php echo $c['id']; ?>, '<?php echo htmlspecialchars($c['nombre'], ENT_QUOTES); ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
$scripts = <<<JS
<script>
const BASE = '<?php echo APP_URL; ?>/public/index.php';

$('#tablaComentarios').DataTable({
    order: [[6, 'desc']],
    columnDefs: [{orderable: false, targets: 7}]
});

function accion(id, tipo) {
    const labels = {
        aprobar:    {titulo:'Aprobar comentario',  btn:'Aprobar',  color:'#28a745'},
        desactivar: {titulo:'Ocultar comentario',  btn:'Ocultar',  color:'#6c757d'},
        verificar:  {titulo:'Verificar comentario',btn:'Verificar',color:'#17a2b8'},
    };
    const l = labels[tipo];
    Swal.fire({
        title: l.titulo, icon: 'question',
        showCancelButton: true,
        confirmButtonText: l.btn,
        cancelButtonText: 'Cancelar',
        confirmButtonColor: l.color
    }).then(r => {
        if (!r.isConfirmed) return;
        fetch(BASE + '?controller=comentarios&action=' + tipo + '&id=' + id)
            .then(r => r.json())
            .then(d => {
                Swal.fire({
                    icon: d.success ? 'success' : 'error',
                    title: d.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => location.reload());
            });
    });
}

function eliminar(id, nombre) {
    Swal.fire({
        title: 'Eliminar comentario',
        html: 'De: <strong>' + nombre + '</strong><br><small class="text-danger">Esta acción no se puede deshacer.</small>',
        icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'Eliminar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#dc3545'
    }).then(r => {
        if (!r.isConfirmed) return;
        fetch(BASE + '?controller=comentarios&action=eliminar&id=' + id)
            .then(r => r.json())
            .then(d => {
                Swal.fire({
                    icon: d.success ? 'success' : 'error',
                    title: d.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => location.reload());
            });
    });
}
</script>
JS;
require_once VIEWS_PATH . '/layouts/main.php';
