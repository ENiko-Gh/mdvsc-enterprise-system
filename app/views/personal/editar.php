<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-users"></i> Editar Personal
        </h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="index.php?controller=personal&action=actualizar">
            <input type="hidden" name="id_personal" value="<?php echo $personal['id_personal'] ?? $personal['id'] ?? 0; ?>">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombre *</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($personal['nombre'] ?? ''); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="apellido" class="form-label">Apellido *</label>
                    <input type="text" class="form-control" id="apellido" name="apellido" value="<?php echo htmlspecialchars($personal['apellido'] ?? ''); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="fecha_nacimiento" class="form-label">Fecha Nacimiento *</label>
                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo htmlspecialchars($personal['fecha_nacimiento'] ?? ''); ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="edad" class="form-label">Edad</label>
                    <input type="number" class="form-control" id="edad" name="edad" value="<?php echo htmlspecialchars($personal['edad'] ?? ''); ?>" readonly>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="genero" class="form-label">Género *</label>
                    <select class="form-control" id="genero" name="genero" required>
                        <option value="">Seleccione...</option>
                        <option value="Masculino" <?php echo ($personal['genero'] ?? '') == 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
                        <option value="Femenino" <?php echo ($personal['genero'] ?? '') == 'Femenino' ? 'selected' : ''; ?>>Femenino</option>
                        <option value="Otro" <?php echo ($personal['genero'] ?? '') == 'Otro' ? 'selected' : ''; ?>>Otro</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="telefono" class="form-label">Teléfono *</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo htmlspecialchars($personal['telefono'] ?? ''); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($personal['email'] ?? ''); ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo htmlspecialchars($personal['direccion'] ?? ''); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <input type="text" class="form-control" id="ciudad" name="ciudad" value="<?php echo htmlspecialchars($personal['ciudad'] ?? ''); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="estado_usa" class="form-label">Estado</label>
                    <input type="text" class="form-control" id="estado_usa" name="estado_usa" value="<?php echo htmlspecialchars($personal['estado_usa'] ?? ''); ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="area_trabajo" class="form-label">area_trabajo</label>
                    <input type="text" class="form-control" id="area_trabajo" name="area_trabajo" value="<?php echo htmlspecialchars($personal['tipo_discapacidad'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="diagnostico_principal" class="form-label">Diagnóstico Principal</label>
                    <textarea class="form-control" id="diagnostico_principal" name="diagnostico_principal" rows="2"><?php echo htmlspecialchars($personal['diagnostico_principal'] ?? ''); ?></textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="contacto_emergencia" class="form-label">Contacto Emergencia</label>
                    <input type="text" class="form-control" id="contacto_emergencia" name="contacto_emergencia" value="<?php echo htmlspecialchars($personal['contacto_emergencia'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="telefono_emergencia" class="form-label">Teléfono Emergencia</label>
                    <input type="text" class="form-control" id="telefono_emergencia" name="telefono_emergencia" value="<?php echo htmlspecialchars($personal['telefono_emergencia'] ?? ''); ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Personal</button>
            <a href="index.php?controller=personal&action=ver&id=<?php echo $personal['id_personal'] ?? $personal['id'] ?? 0; ?>" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<script>
    document.getElementById('fecha_nacimiento').addEventListener('change', function() {
        if (this.value) {
            const fechaNac = new Date(this.value);
            const hoy = new Date();
            let edad = hoy.getFullYear() - fechaNac.getFullYear();
            const mes = hoy.getMonth() - fechaNac.getMonth();
            if (mes < 0 || (mes === 0 && hoy.getDate() < fechaNac.getDate())) {
                edad--;
            }
            document.getElementById('edad').value = edad;
        }
    });
</script>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>