<?php $content = ob_start(); ?>

<!-- Flash messages -->
<?php if (!empty($_SESSION['flash_ok'])): ?>
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
        <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['flash_ok'];
                                                unset($_SESSION['flash_ok']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['flash_error'];
                                                        unset($_SESSION['flash_error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Header -->
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-0 fw-bold">
            <i class="fas fa-newspaper" style="color:#2d6a4f;"></i> Blog y Noticias
        </h2>
        <small class="text-muted">Gestión de artículos del sitio público</small>
    </div>
    <?php if ($puede_editar): ?>
        <a href="index.php?controller=blog&action=crear"
            class="btn btn-sm px-4 text-white fw-semibold"
            style="background:#2d6a4f;border-radius:10px;">
            <i class="fas fa-plus me-2"></i>Nuevo Artículo
        </a>
    <?php endif; ?>
</div>

<!-- Estadísticas -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-2 fw-bold" style="color:#2d6a4f;"><?php echo $stats['total']; ?></div>
            <div class="text-muted small">Total artículos</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-2 fw-bold text-success"><?php echo $stats['publicados']; ?></div>
            <div class="text-muted small">Publicados</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-2 fw-bold text-warning"><?php echo $stats['borradores']; ?></div>
            <div class="text-muted small">Borradores</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-2 fw-bold text-info"><?php echo number_format($stats['vistas_total']); ?></div>
            <div class="text-muted small">Vistas totales</div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-2">
        <form method="GET" action="index.php" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="hidden" name="controller" value="blog">
            <input type="hidden" name="action" value="index">
            <input type="text" name="q" value="<?php echo htmlspecialchars($buscar); ?>"
                class="form-control form-control-sm" style="max-width:220px;"
                placeholder="Buscar artículo...">
            <select name="cat" class="form-select form-select-sm" style="max-width:160px;">
                <option value="">Todas las categorías</option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?php echo $c['nombre_es']; ?>"
                        <?php echo $cat === $c['nombre_es'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['nombre_es']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="estado" class="form-select form-select-sm" style="max-width:140px;">
                <option value="">Todos</option>
                <option value="1" <?php echo $estado === '1' ? 'selected' : ''; ?>>Publicados</option>
                <option value="0" <?php echo $estado === '0' ? 'selected' : ''; ?>>Borradores</option>
            </select>
            <button class="btn btn-sm btn-outline-secondary" type="submit">
                <i class="fas fa-filter me-1"></i>Filtrar
            </button>
            <?php if ($buscar || $cat || $estado !== ''): ?>
                <a href="index.php?controller=blog&action=index" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-times"></i>
                </a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Tabla de posts -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($posts)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fas fa-newspaper fa-3x mb-3 opacity-25"></i>
                <p class="mb-2">No hay artículos<?php echo $buscar ? ' con "' . htmlspecialchars($buscar) . '"' : ''; ?>.</p>
                <?php if ($puede_editar): ?>
                    <a href="index.php?controller=blog&action=crear" class="btn btn-sm btn-outline-success">
                        Crear primer artículo
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:40%">Título</th>
                            <th>Categoría</th>
                            <th>Estado</th>
                            <th>Landing</th>
                            <th>Fecha</th>
                            <th>Vistas</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $p): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark" style="max-width:300px;">
                                        <?php echo htmlspecialchars($p['titulo_es']); ?>
                                    </div>
                                    <?php if ($p['titulo_en']): ?>
                                        <small class="text-muted">
                                            <i class="fas fa-globe me-1"></i>
                                            <?php echo htmlspecialchars(mb_substr($p['titulo_en'], 0, 50)); ?>...
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge rounded-pill"
                                        style="background:rgba(45,106,79,0.12);color:#2d6a4f;font-weight:600;">
                                        <?php echo htmlspecialchars($p['categoria']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($p['publicado']): ?>
                                        <span class="badge bg-success">Publicado</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Borrador</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($p['destacado']): ?>
                                        <i class="fas fa-star text-warning" title="Aparece en landing"></i>
                                    <?php else: ?>
                                        <i class="far fa-star text-muted" title="No aparece en landing"></i>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small><?php echo $p['fecha_pub'] ? date('d/m/Y', strtotime($p['fecha_pub'])) : '—'; ?></small>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <i class="fas fa-eye me-1"></i><?php echo number_format($p['vistas']); ?>
                                    </small>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <!-- Ver -->
                                        <a href="index.php?controller=blog&action=ver&id=<?php echo $p['id']; ?>"
                                            class="btn btn-sm btn-outline-secondary" title="Ver artículo">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if ($puede_editar): ?>
                                            <!-- Editar -->
                                            <a href="index.php?controller=blog&action=editar&id=<?php echo $p['id']; ?>"
                                                class="btn btn-sm btn-outline-primary" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <!-- Toggle publicado -->
                                            <a href="index.php?controller=blog&action=togglePublicado&id=<?php echo $p['id']; ?>"
                                                class="btn btn-sm <?php echo $p['publicado'] ? 'btn-outline-warning' : 'btn-outline-success'; ?>"
                                                title="<?php echo $p['publicado'] ? 'Despublicar' : 'Publicar'; ?>"
                                                onclick="return confirm('¿Cambiar estado del artículo?')">
                                                <i class="fas fa-<?php echo $p['publicado'] ? 'eye-slash' : 'check'; ?>"></i>
                                            </a>
                                            <!-- Eliminar -->
                                            <a href="index.php?controller=blog&action=eliminar&id=<?php echo $p['id']; ?>"
                                                class="btn btn-sm btn-outline-danger" title="Eliminar"
                                                onclick="return confirm('¿Eliminar este artículo? Esta acción no se puede deshacer.')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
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

<p class="text-muted small mt-3">
    <i class="fas fa-info-circle me-1"></i>
    Los artículos marcados con <i class="fas fa-star text-warning"></i> aparecen en la sección Blog del sitio público.
    Solo se muestran los 3 más recientes con estado <strong>Publicado + Destacado</strong>.
</p>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>