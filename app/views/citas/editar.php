<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-calendar-alt"></i> Editar Cita
        </h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="index.php?controller=citas&action=actualizar">
            <input type="hidden" name="id_cita" value="<?php echo $cita['id_cita'] ?? 0; ?>">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="id_paciente" class="form-label">Personal *</label>
                    <select class="form-control" id="id_paciente" name="id_paciente" required>
                        <option value="">Seleccione Personal...</option>
                        <?php if (!empty($pacientes)): ?>
                            <?php foreach ($pacientes as $p): ?>
                                <option value="<?php echo $p['id_paciente'] ?? $p['id'] ?? 0; ?>" <?php echo ($p['id_paciente'] ?? 0) == ($cita['id_paciente'] ?? 0) ? 'selected' : ''; ?>>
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
                                <option value="<?php echo $t['id_terapeuta'] ?? $t['id'] ?? 0; ?>" <?php echo ($t['id_terapeuta'] ?? 0) == ($cita['id_terapeuta'] ?? 0) ? 'selected' : ''; ?>>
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
                                <option value="<?php echo $s['id_servicio'] ?? 0; ?>" data-costo="<?php echo $s['costo_base'] ?? 0; ?>" <?php echo ($s['id_servicio'] ?? 0) == ($cita['id_servicio'] ?? 0) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($s['nombre'] ?? ''); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="costo_sesion" class="form-label">Costo Sesión</label>
                    <input type="number" step="0.01" class="form-control" id="costo_sesion" name="costo_sesion" value="<?php echo $cita['costo_sesion'] ?? 0; ?>" readonly>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="fecha_cita" class="form-label">Fecha *</label>
                    <input type="date" class="form-control" id="fecha_cita" name="fecha_cita" value="<?php echo $cita['fecha_cita'] ?? date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="hora_inicio" class="form-label">Hora Inicio *</label>
                    <input type="time" class="form-control" id="hora_inicio" name="hora_inicio" value="<?php echo substr($cita['hora_inicio'] ?? '', 0, 5); ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="hora_fin" class="form-label">Hora Fin *</label>
                    <input type="time" class="form-control" id="hora_fin" name="hora_fin" value="<?php echo substr($cita['hora_fin'] ?? '', 0, 5); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="modalidad" class="form-label">Modalidad</label>
                    <select class="form-control" id="modalidad" name="modalidad">
                        <option value="Presencial" <?php echo ($cita['modalidad'] ?? 'Presencial') == 'Presencial' ? 'selected' : ''; ?>>Presencial</option>
                        <option value="Virtual" <?php echo ($cita['modalidad'] ?? '') == 'Virtual' ? 'selected' : ''; ?>>Virtual</option>
                        <option value="Domicilio" <?php echo ($cita['modalidad'] ?? '') == 'Domicilio' ? 'selected' : ''; ?>>Domicilio</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="estado_cita" class="form-label">Estado</label>
                    <select class="form-control" id="estado_cita" name="estado_cita">
                        <option value="programada" <?php echo ($cita['estado_cita'] ?? '') == 'programada' ? 'selected' : ''; ?>>Programada</option>
                        <option value="confirmada" <?php echo ($cita['estado_cita'] ?? '') == 'confirmada' ? 'selected' : ''; ?>>Confirmada</option>
                        <option value="en_progreso" <?php echo ($cita['estado_cita'] ?? '') == 'en_progreso' ? 'selected' : ''; ?>>En Progreso</option>
                        <option value="completada" <?php echo ($cita['estado_cita'] ?? '') == 'completada' ? 'selected' : ''; ?>>Completada</option>
                        <option value="cancelada" <?php echo ($cita['estado_cita'] ?? '') == 'cancelada' ? 'selected' : ''; ?>>Cancelada</option>
                        <option value="no_asistio" <?php echo ($cita['estado_cita'] ?? '') == 'no_asistio' ? 'selected' : ''; ?>>No Asistió</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="metodo_pago" class="form-label">Método de Pago</label>
                    <select class="form-control" id="metodo_pago" name="metodo_pago">
                        <option value="">Seleccione...</option>
                        <option value="Efectivo" <?php echo ($cita['metodo_pago'] ?? '') == 'Efectivo' ? 'selected' : ''; ?>>Efectivo</option>
                        <option value="Tarjeta" <?php echo ($cita['metodo_pago'] ?? '') == 'Tarjeta' ? 'selected' : ''; ?>>Tarjeta</option>
                        <option value="Seguro" <?php echo ($cita['metodo_pago'] ?? '') == 'Seguro' ? 'selected' : ''; ?>>Seguro</option>
                        <option value="Otro" <?php echo ($cita['metodo_pago'] ?? '') == 'Otro' ? 'selected' : ''; ?>>Otro</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="pago_realizado" name="pago_realizado" value="1" <?php echo ($cita['pago_realizado'] ?? 0) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="pago_realizado">
                            Pago realizado
                        </label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="motivo_consulta" class="form-label">Motivo de Consulta</label>
                    <textarea class="form-control" id="motivo_consulta" name="motivo_consulta" rows="2"><?php echo htmlspecialchars($cita['motivo_consulta'] ?? ''); ?></textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="observaciones" class="form-label">Observaciones</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="2"><?php echo htmlspecialchars($cita['observaciones'] ?? ''); ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Cita</button>
            <a href="index.php?controller=citas&action=ver&id=<?php echo $cita['id_cita'] ?? 0; ?>" class="btn btn-secondary">Cancelar</a>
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