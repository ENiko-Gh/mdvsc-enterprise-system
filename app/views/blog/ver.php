<?php
ob_start();
// Detectar si viene del landing (ver_publico) o del dashboard (ver)
$desde_landing = !isset($_SESSION['user_id']) || !empty($_GET['slug']);
$lang_vista    = $post['lang'] ?? 'es';
$titulo_show   = $post['titulo_actual']    ?? ($lang_vista === 'en' && !empty($post['titulo_en'])    ? $post['titulo_en']    : $post['titulo_es']);
$excerpt_show  = $post['excerpt_actual']   ?? ($lang_vista === 'en' && !empty($post['excerpt_en'])   ? $post['excerpt_en']   : $post['excerpt_es']);
$contenido_show = $post['contenido_actual'] ?? ($lang_vista === 'en' && !empty($post['contenido_en']) ? $post['contenido_en'] : $post['contenido_es']);
$volver_url    = $desde_landing ? 'landing.php?lang=' . $lang_vista . '#blog' : 'index.php?controller=blog&action=index';
?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <a href="<?php echo $volver_url; ?>" class="btn btn-sm btn-outline-secondary me-2">
            <i class="fas fa-arrow-left me-1"></i> <?php echo $lang_vista === 'en' ? 'Back' : 'Volver'; ?>
        </a>
        <?php if (!empty($puede_editar)): ?>
            <a href="index.php?controller=blog&action=editar&id=<?php echo $post['id']; ?>"
                class="btn btn-sm btn-outline-primary">
                <i class="fas fa-edit me-1"></i> Editar
            </a>
        <?php endif; ?>
    </div>
    <div class="d-flex gap-2">
        <?php if ($post['publicado']): ?>
            <span class="badge bg-success">Publicado</span>
        <?php else: ?>
            <span class="badge bg-warning text-dark">Borrador</span>
        <?php endif; ?>
        <?php if ($post['destacado']): ?>
            <span class="badge" style="background:#2d6a4f;">
                <i class="fas fa-star me-1"></i>Destacado en landing
            </span>
        <?php endif; ?>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm overflow-hidden">

            <!-- Imagen -->
            <?php if (!empty($post['imagen_url'])): ?>
                <img src="<?php echo htmlspecialchars($post['imagen_url']); ?>"
                    class="card-img-top" style="max-height:360px;object-fit:cover;"
                    alt="<?php echo htmlspecialchars($post['titulo_es']); ?>">
            <?php endif; ?>

            <div class="card-body p-4 p-lg-5">

                <!-- Meta -->
                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                    <span class="badge rounded-pill px-3 py-2 fw-semibold"
                        style="background:rgba(45,106,79,0.1);color:#2d6a4f;">
                        <?php echo htmlspecialchars($post['categoria']); ?>
                    </span>
                    <?php if ($post['fecha_pub']): ?>
                        <span class="text-muted small">
                            <i class="fas fa-calendar-alt me-1"></i>
                            <?php echo date('d \d\e F \d\e Y', strtotime($post['fecha_pub'])); ?>
                        </span>
                    <?php endif; ?>
                    <?php if ($post['autor_nombre']): ?>
                        <span class="text-muted small">
                            <i class="fas fa-user me-1"></i>
                            <?php echo htmlspecialchars($post['autor_nombre']); ?>
                        </span>
                    <?php endif; ?>
                    <span class="text-muted small ms-auto">
                        <i class="fas fa-eye me-1"></i>
                        <?php echo number_format($post['vistas']); ?> vistas
                    </span>
                </div>

                <!-- Título principal -->
                <h1 class="fw-bold mb-2" style="color:#1b4332;font-size:1.9rem;line-height:1.3;">
                    <?php echo htmlspecialchars($titulo_show); ?>
                </h1>

                <!-- Título en otro idioma (solo en dashboard) -->
                <?php if (!$desde_landing && !empty($post['titulo_en']) && $lang_vista !== 'en'): ?>
                    <p class="text-muted fst-italic mb-3">
                        🇺🇸 <?php echo htmlspecialchars($post['titulo_en']); ?>
                    </p>
                <?php endif; ?>

                <!-- Resumen -->
                <?php if (!empty($excerpt_show)): ?>
                    <div class="p-3 rounded mb-4"
                        style="background:rgba(45,106,79,0.06);border-left:4px solid #2d6a4f;">
                        <p class="mb-0 fw-semibold text-muted">
                            <?php echo htmlspecialchars($excerpt_show); ?>
                        </p>
                    </div>
                <?php endif; ?>

                <hr class="mb-4">

                <!-- Contenido principal -->
                <div class="article-content" style="line-height:1.85;color:#374151;font-size:1.02rem;">
                    <?php echo $contenido_show; ?>
                </div>

                <!-- Contenido EN (solo en dashboard, si existe y no estamos en EN) -->
                <?php if (!$desde_landing && !empty($post['contenido_en']) && $lang_vista !== 'en'): ?>
                    <hr class="my-5">
                    <div class="p-3 rounded mb-3"
                        style="background:#f0f9ff;border-left:4px solid #0284c7;">
                        <strong class="text-primary">🇺🇸 English version</strong>
                    </div>
                    <h2 class="fw-bold mb-3" style="font-size:1.5rem;">
                        <?php echo htmlspecialchars($post['titulo_en'] ?? ''); ?>
                    </h2>
                    <div class="article-content" style="line-height:1.85;color:#374151;">
                        <?php echo $post['contenido_en']; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>