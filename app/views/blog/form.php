<?php $content = ob_start();
$esEdicion = !empty($post['id']);
$titulo_pagina = $esEdicion ? 'Editar Artículo' : 'Nuevo Artículo';
?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h2 class="mb-0 fw-bold">
        <i class="fas fa-<?php echo $esEdicion ? 'edit' : 'plus-circle'; ?>" style="color:#2d6a4f;"></i>
        <?php echo $titulo_pagina; ?>
    </h2>
    <a href="index.php?controller=blog&action=index" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Volver
    </a>
</div>

<!-- Errores -->
<?php if (!empty($errores)): ?>
    <div class="alert alert-danger mb-4">
        <strong><i class="fas fa-exclamation-triangle me-2"></i>Errores:</strong>
        <ul class="mb-0 mt-1">
            <?php foreach ($errores as $e): ?>
                <li><?php echo htmlspecialchars($e); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST"
    action="index.php?controller=blog&action=<?php echo $esEdicion ? 'actualizar' : 'guardar'; ?>"
    enctype="multipart/form-data">

    <?php if ($esEdicion): ?>
        <input type="hidden" name="id" value="<?php echo (int)$post['id']; ?>">
    <?php endif; ?>

    <div class="row g-4">

        <!-- Columna principal -->
        <div class="col-lg-8">

            <!-- Pestañas ES / EN -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom-0 pt-3">
                    <ul class="nav nav-tabs card-header-tabs" id="langTabs">
                        <li class="nav-item">
                            <button class="nav-link active fw-semibold" data-bs-toggle="tab"
                                data-bs-target="#tab-es" type="button">
                                🇪🇸 Español <span class="text-danger">*</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab"
                                data-bs-target="#tab-en" type="button">
                                🇺🇸 English
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body tab-content pt-3">

                    <!-- Español -->
                    <div class="tab-pane fade show active" id="tab-es">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Título <span class="text-danger">*</span></label>
                            <input type="text" name="titulo_es" class="form-control"
                                value="<?php echo htmlspecialchars($post['titulo_es'] ?? ''); ?>"
                                placeholder="Título del artículo en español" required
                                oninput="generarSlug(this.value)">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Resumen <span class="text-danger">*</span></label>
                            <textarea name="excerpt_es" class="form-control" rows="2"
                                placeholder="Breve descripción que aparece en las tarjetas del blog (máx. 200 caracteres)"
                                maxlength="200" required><?php echo htmlspecialchars($post['excerpt_es'] ?? ''); ?></textarea>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold">Contenido completo <span class="text-danger">*</span></label>
                            <textarea name="contenido_es" class="form-control" rows="10"
                                placeholder="Escribe el artículo completo. Puedes usar HTML básico: &lt;p&gt;, &lt;strong&gt;, &lt;ul&gt;, &lt;li&gt;, etc."
                                required><?php echo htmlspecialchars($post['contenido_es'] ?? ''); ?></textarea>
                            <small class="text-muted">Acepta HTML básico para formato.</small>
                        </div>
                    </div>

                    <!-- English -->
                    <div class="tab-pane fade" id="tab-en">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Title <small class="text-muted">(optional)</small></label>
                            <input type="text" name="titulo_en" class="form-control"
                                value="<?php echo htmlspecialchars($post['titulo_en'] ?? ''); ?>"
                                placeholder="Article title in English">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Summary <small class="text-muted">(optional)</small></label>
                            <textarea name="excerpt_en" class="form-control" rows="2"
                                placeholder="Short description for blog cards" maxlength="200"><?php echo htmlspecialchars($post['excerpt_en'] ?? ''); ?></textarea>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold">Full content <small class="text-muted">(optional)</small></label>
                            <textarea name="contenido_en" class="form-control" rows="10"
                                placeholder="Write the full article in English. Basic HTML allowed."><?php echo htmlspecialchars($post['contenido_en'] ?? ''); ?></textarea>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- Columna lateral -->
        <div class="col-lg-4">

            <!-- Publicación -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header fw-bold bg-white">
                    <i class="fas fa-cog me-2" style="color:#2d6a4f;"></i>Publicación
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Categoría <span class="text-danger">*</span></label>
                        <select name="categoria" class="form-select form-select-sm" required>
                            <?php foreach ($categorias as $c): ?>
                                <option value="<?php echo htmlspecialchars($c['nombre_es']); ?>"
                                    <?php echo ($post['categoria'] ?? '') === $c['nombre_es'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['nombre_es']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Fecha de publicación</label>
                        <input type="date" name="fecha_pub" class="form-control form-control-sm"
                            value="<?php echo $post['fecha_pub'] ?? date('Y-m-d'); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Autor (nombre a mostrar)</label>
                        <input type="text" name="autor_nombre" class="form-control form-control-sm"
                            value="<?php echo htmlspecialchars($post['autor_nombre'] ?? ($_SESSION['nombre'] ?? 'Equipo MDV')); ?>"
                            placeholder="Ej: Sylvia Torres">
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="publicado" id="chkPublicado"
                            <?php echo ($post['publicado'] ?? 0) ? 'checked' : ''; ?>>
                        <label class="form-check-label small fw-semibold" for="chkPublicado">
                            Publicar artículo
                        </label>
                        <div class="text-muted" style="font-size:.75rem;">Visible en el sitio público</div>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="destacado" id="chkDestacado"
                            <?php echo ($post['destacado'] ?? 0) ? 'checked' : ''; ?>>
                        <label class="form-check-label small fw-semibold" for="chkDestacado">
                            Destacar en landing
                        </label>
                        <div class="text-muted" style="font-size:.75rem;">Aparece en la sección Blog de la página principal</div>
                    </div>
                </div>
            </div>

            <!-- Imagen -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header fw-bold bg-white">
                    <i class="fas fa-image me-2" style="color:#2d6a4f;"></i>Imagen
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <label class="form-label fw-semibold small">URL de imagen</label>
                        <input type="url" name="imagen_url" class="form-control form-control-sm"
                            id="imgUrl"
                            value="<?php echo htmlspecialchars($post['imagen_url'] ?? ''); ?>"
                            placeholder="https://..."
                            oninput="previewImg(this.value)">
                        <small class="text-muted">Pega la URL de la imagen (Unsplash, etc.)</small>
                    </div>
                    <div id="imgPreviewWrap" style="<?php echo empty($post['imagen_url']) ? 'display:none;' : ''; ?>">
                        <img id="imgPreview"
                            src="<?php echo htmlspecialchars($post['imagen_url'] ?? ''); ?>"
                            class="img-fluid rounded" style="max-height:140px;object-fit:cover;width:100%;"
                            alt="Preview">
                    </div>
                </div>
            </div>

            <!-- SEO Slug -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header fw-bold bg-white">
                    <i class="fas fa-link me-2" style="color:#2d6a4f;"></i>URL (SEO)
                </div>
                <div class="card-body">
                    <input type="text" name="slug" class="form-control form-control-sm" id="slugInput"
                        value="<?php echo htmlspecialchars($post['slug'] ?? ''); ?>"
                        placeholder="se-genera-automaticamente">
                    <small class="text-muted">Se genera del título. Puedes editarlo manualmente.</small>
                </div>
            </div>

            <!-- Botones -->
            <div class="d-grid gap-2">
                <button type="submit" class="btn text-white fw-semibold"
                    style="background:#2d6a4f;">
                    <i class="fas fa-save me-2"></i>
                    <?php echo $esEdicion ? 'Guardar Cambios' : 'Crear Artículo'; ?>
                </button>
                <a href="index.php?controller=blog&action=index"
                    class="btn btn-outline-secondary">
                    Cancelar
                </a>
            </div>

        </div>
    </div>

</form>

<script>
    function generarSlug(titulo) {
        const slug = titulo
            .toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        const input = document.getElementById('slugInput');
        if (!input.dataset.editado) input.value = slug;
    }

    document.getElementById('slugInput').addEventListener('input', function() {
        this.dataset.editado = '1';
    });

    function previewImg(url) {
        const wrap = document.getElementById('imgPreviewWrap');
        const img = document.getElementById('imgPreview');
        if (url) {
            img.src = url;
            wrap.style.display = 'block';
        } else {
            wrap.style.display = 'none';
        }
    }
</script>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>