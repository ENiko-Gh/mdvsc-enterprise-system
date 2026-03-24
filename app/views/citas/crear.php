<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-calendar-alt"></i> Nueva Cita
        </h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="index.php?controller=citas&action=guardar">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="id_personal" class="form-label">Personal *</label>
                    <select class="form-control" id="id_paciente" name="id_paciente" required>
                        <option value="">Seleccione Personal...</option>
                        <?php if (!empty($Personal)): ?>
                            <?php foreach ($Personal as $p): ?>
                                <option value="<?php echo $p['id_paciente'] ?? $p['id'] ?? 0; ?>">
                                    <?php echo htmlspecialchars($p['nombre_completo'] ?? ($p['nombre'] . ' ' . $p['apellido'])); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="id_terapeuta" class="form-label">Terapeuta *</label>
                    <select class="form-control" id="id_terapeuta" name="id_terapeuta" required>
                        <option value="">Seleccione terapeuta...</option>
                        <?php if (!empty($terapeutas)): ?>
                            <?php foreach ($terapeutas as $t): ?>
                                <option value="<?php echo $t['id_terapeuta'] ?? $t['id'] ?? 0; ?>">
                                    <?php echo htmlspecialchars($t['nombre_completo'] ?? ($t['nombre'] . ' ' . $t['apellido'])); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="id_servicio" class="form-label">Servicio *</label>
                    <select class="form-control" id="id_servicio" name="id_servicio" required>
                        <option value="">Seleccione servicio...</option>
                        <?php if (!empty($servicios)): ?>
                            <?php foreach ($servicios as $s): ?>
                                <option value="<?php echo $s['id_servicio'] ?? 0; ?>" data-costo="<?php echo $s['costo_base'] ?? 0; ?>">
                                    <?php echo htmlspecialchars($s['nombre'] ?? ''); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="costo_sesion" class="form-label">Costo Sesión</label>
                    <input type="number" step="0.01" class="form-control" id="costo_sesion" name="costo_sesion" readonly>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="fecha_cita" class="form-label">Fecha *</label>
                    <input type="date" class="form-control" id="fecha_cita" name="fecha_cita" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="hora_inicio" class="form-label">Hora Inicio *</label>
                    <input type="time" class="form-control" id="hora_inicio" name="hora_inicio" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="hora_fin" class="form-label">Hora Fin *</label>
                    <input type="time" class="form-control" id="hora_fin" name="hora_fin" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="modalidad" class="form-label">Modalidad</label>
                    <select class="form-control" id="modalidad" name="modalidad">
                        <option value="Presencial">Presencial</option>
                        <option value="Virtual">Virtual</option>
                        <option value="Domicilio">Domicilio</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="metodo_pago" class="form-label">Método de Pago</label>
                    <select class="form-control" id="metodo_pago" name="metodo_pago">
                        <option value="">Seleccione...</option>
                        <option value="Efectivo">Efectivo</option>
                        <option value="Tarjeta">Tarjeta</option>
                        <option value="Seguro">Seguro</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="motivo_consulta" class="form-label">Motivo de Consulta</label>
                    <textarea class="form-control" id="motivo_consulta" name="motivo_consulta" rows="2"></textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="observaciones" class="form-label">Observaciones</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="2"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Cita</button>
            <a href="index.php?controller=citas&action=index" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<script>
    document.getElementById('id_servicio').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const costo = selected.getAttribute('data-costo') || 0;
        document.getElementById('costo_sesion').value = costo;
    });
</script>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>