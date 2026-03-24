<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-concierge-bell"></i> Editar Servicio
        </h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="index.php?controller=servicios&action=actualizar">
            <input type="hidden" name="id_servicio" value="<?php echo $servicio['id_servicio'] ?? 0; ?>">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombre *</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($servicio['nombre'] ?? ''); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tipo_servicio" class="form-label">Tipo de Servicio *</label>
                    <select class="form-control" id="tipo_servicio" name="tipo_servicio" required>
                        <option value="">Seleccione...</option>
                        <option value="Terapia" <?php echo ($servicio['tipo_servicio'] ?? '') == 'Terapia' ? 'selected' : ''; ?>>Terapia</option>
                        <option value="Evaluación" <?php echo ($servicio['tipo_servicio'] ?? '') == 'Evaluación' ? 'selected' : ''; ?>>Evaluación</option>
                        <option value="Consulta" <?php echo ($servicio['tipo_servicio'] ?? '') == 'Consulta' ? 'selected' : ''; ?>>Consulta</option>
                        <option value="Taller" <?php echo ($servicio['tipo_servicio'] ?? '') == 'Taller' ? 'selected' : ''; ?>>Taller</option>
                        <option value="Otro" <?php echo ($servicio['tipo_servicio'] ?? '') == 'Otro' ? 'selected' : ''; ?>>Otro</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?php echo htmlspecialchars($servicio['descripcion'] ?? ''); ?></textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="costo_base" class="form-label">Costo Base *</label>
                    <input type="number" step="0.01" class="form-control" id="costo_base" name="costo_base" value="<?php echo $servicio['costo_base'] ?? 0; ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="duracion_minutos" class="form-label">Duración (minutos) *</label>
                    <input type="number" class="form-control" id="duracion_minutos" name="duracion_minutos" value="<?php echo $servicio['duracion_minutos'] ?? 60; ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="capacidad_maxima" class="form-label">Capacidad Máxima</label>
                    <input type="number" class="form-control" id="capacidad_maxima" name="capacidad_maxima" value="<?php echo $servicio['capacidad_maxima'] ?? 1; ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="requiere_autorizacion" name="requiere_autorizacion" value="1" <?php echo ($servicio['requiere_autorizacion'] ?? 0) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="requiere_autorizacion">
                            Requiere autorización
                        </label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="observaciones" class="form-label">Observaciones</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="2"><?php echo htmlspecialchars($servicio['observaciones'] ?? ''); ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Servicio</button>
            <a href="index.php?controller=servicios&action=ver&id=<?php echo $servicio['id_servicio'] ?? 0; ?>" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>