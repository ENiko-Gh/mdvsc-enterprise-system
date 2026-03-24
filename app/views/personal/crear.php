<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-users"></i> Nuevo Personal
        </h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="index.php?controller=personal&action=guardar">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombre *</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="apellido" class="form-label">Apellido *</label>
                    <input type="text" class="form-control" id="apellido" name="apellido" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="fecha_nacimiento" class="form-label">Fecha Nacimiento *</label>
                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="edad" class="form-label">Edad</label>
                    <input type="number" class="form-control" id="edad" name="edad" readonly>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="genero" class="form-label">Género *</label>
                    <select class="form-control" id="genero" name="genero" required>
                        <option value="">Seleccione...</option>
                        <option value="Masculino">Masculino</option>
                        <option value="Femenino">Femenino</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="telefono" class="form-label">Teléfono *</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="direccion" name="direccion">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <input type="text" class="form-control" id="ciudad" name="ciudad">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="estado_usa" class="form-label">Estado</label>
                    <input type="text" class="form-control" id="estado_usa" name="estado_usa">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="area_trabajo" class="form-label">area_trabajo</label>
                    <input type="text" class="form-control" id="area_trabajo" name="area_trabajo">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="diagnostico_principal" class="form-label">Diagnóstico Principal</label>
                    <textarea class="form-control" id="diagnostico_principal" name="diagnostico_principal" rows="2"></textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="contacto_emergencia" class="form-label">Contacto Emergencia</label>
                    <input type="text" class="form-control" id="contacto_emergencia" name="contacto_emergencia">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="telefono_emergencia" class="form-label">Teléfono Emergencia</label>
                    <input type="text" class="form-control" id="telefono_emergencia" name="telefono_emergencia">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Personal</button>
            <a href="index.php?controller=personal&action=index" class="btn btn-secondary">Cancelar</a>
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