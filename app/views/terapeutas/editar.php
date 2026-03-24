<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-user-md"></i> Editar Terapeuta
        </h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="index.php?controller=terapeutas&action=actualizar">
            <input type="hidden" name="id_terapeuta" value="<?php echo $terapeuta['id_terapeuta'] ?? $terapeuta['id'] ?? 0; ?>">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombre *</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($terapeuta['nombre'] ?? ''); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="apellido" class="form-label">Apellido *</label>
                    <input type="text" class="form-control" id="apellido" name="apellido" value="<?php echo htmlspecialchars($terapeuta['apellido'] ?? ''); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="telefono" class="form-label">Teléfono *</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo htmlspecialchars($terapeuta['telefono'] ?? ''); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($terapeuta['email'] ?? ''); ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="especialidad" class="form-label">Especialidad *</label>
                    <input type="text" class="form-control" id="especialidad" name="especialidad" value="<?php echo htmlspecialchars($terapeuta['especialidad'] ?? ''); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="numero_licencia" class="form-label">Número de Licencia</label>
                    <input type="text" class="form-control" id="numero_licencia" name="numero_licencia" value="<?php echo htmlspecialchars($terapeuta['numero_licencia'] ?? ''); ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo htmlspecialchars($terapeuta['fecha_nacimiento'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="genero" class="form-label">Género</label>
                    <select class="form-control" id="genero" name="genero">
                        <option value="">Seleccione...</option>
                        <option value="Masculino" <?php echo ($terapeuta['genero'] ?? '') == 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
                        <option value="Femenino" <?php echo ($terapeuta['genero'] ?? '') == 'Femenino' ? 'selected' : ''; ?>>Femenino</option>
                        <option value="Otro" <?php echo ($terapeuta['genero'] ?? '') == 'Otro' ? 'selected' : ''; ?>>Otro</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <textarea class="form-control" id="direccion" name="direccion" rows="2"><?php echo htmlspecialchars($terapeuta['direccion'] ?? ''); ?></textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="fecha_contratacion" class="form-label">Fecha de Contratación</label>
                    <input type="date" class="form-control" id="fecha_contratacion" name="fecha_contratacion" value="<?php echo htmlspecialchars($terapeuta['fecha_contratacion'] ?? date('Y-m-d')); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="horario_trabajo" class="form-label">Horario de Trabajo</label>
                    <input type="text" class="form-control" id="horario_trabajo" name="horario_trabajo" value="<?php echo htmlspecialchars($terapeuta['horario_trabajo'] ?? ''); ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="observaciones" class="form-label">Observaciones</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="3"><?php echo htmlspecialchars($terapeuta['observaciones'] ?? ''); ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Terapeuta</button>
            <a href="index.php?controller=terapeutas&action=ver&id=<?php echo $terapeuta['id_terapeuta'] ?? $terapeuta['id'] ?? 0; ?>" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>