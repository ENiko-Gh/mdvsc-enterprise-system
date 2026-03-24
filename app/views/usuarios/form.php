<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Vista: Formulario de Usuario (crear / editar)
 * Ruta: app/views/usuarios/form.php
 */

ob_start();
$esEdicion = !empty($usuario['id_usuario']);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">
            <i class="fas fa-<?php echo $esEdicion ? 'user-edit' : 'user-plus'; ?> me-2"></i>
            <?php echo $esEdicion ? 'Editar Usuario' : 'Nuevo Usuario'; ?>
        </h1>
    </div>
    <a href="<?php echo APP_URL; ?>/public/index.php?controller=usuarios&action=index"
        class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Volver
    </a>
</div>

<!-- Errores -->
<?php if (!empty($errores)): ?>
    <div class="alert alert-danger">
        <strong><i class="fas fa-exclamation-triangle me-2"></i>Por favor corrige los siguientes errores:</strong>
        <ul class="mb-0 mt-2">
            <?php foreach ($errores as $e): ?>
                <li><?php echo htmlspecialchars($e); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST"
    action="<?php echo APP_URL; ?>/public/index.php?controller=usuarios&action=<?php echo $esEdicion ? 'actualizar' : 'guardar'; ?>">

    <?php if ($esEdicion): ?>
        <input type="hidden" name="id" value="<?php echo (int)$usuario['id_usuario']; ?>">
    <?php endif; ?>

    <div class="row">

        <!-- Columna principal -->
        <div class="col-lg-8">

            <!-- Información personal -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-id-card me-2"></i>Información del Usuario
                </div>
                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-12">
                            <label class="form-label fw-semibold">
                                Nombre completo <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nombre_completo" class="form-control"
                                value="<?php echo htmlspecialchars($usuario['nombre_completo'] ?? ''); ?>"
                                placeholder="Ej: Sylvia Torres - Administradora" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Correo electrónico <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email" class="form-control"
                                value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>"
                                placeholder="correo@milagrodevida.org" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Username <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text text-muted">@</span>
                                <input type="text" name="username" class="form-control"
                                    value="<?php echo htmlspecialchars($usuario['username'] ?? ''); ?>"
                                    placeholder="username_sistema" required
                                    pattern="[a-zA-Z0-9_]+"
                                    title="Solo letras, números y guion bajo">
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Contraseña -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-lock me-2"></i>Contraseña
                    <?php if ($esEdicion): ?>
                        <small class="fw-normal opacity-75 ms-1">(dejar vacío para no cambiar)</small>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-5">
                            <label class="form-label fw-semibold">
                                Contraseña<?php echo !$esEdicion ? ' <span class="text-danger">*</span>' : ''; ?>
                            </label>
                            <div class="input-group">
                                <input type="password" name="password" id="inputPassword"
                                    class="form-control"
                                    placeholder="Mínimo 8 caracteres"
                                    <?php echo !$esEdicion ? 'required minlength="8"' : 'minlength="8"'; ?>>
                                <button type="button" class="btn btn-outline-secondary"
                                    onclick="togglePwd('inputPassword', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Contraseña generada</label>
                            <input type="text" id="pwdAutoGen" class="form-control"
                                placeholder="Haz click en 🎲" readonly>
                        </div>

                        <div class="col-md-2 d-flex gap-1">
                            <button type="button" class="btn btn-outline-secondary flex-fill"
                                onclick="genPwd()" title="Generar contraseña">
                                🎲
                            </button>
                            <button type="button" class="btn btn-outline-primary flex-fill"
                                onclick="usarPwd()" title="Usar esta contraseña">
                                <i class="fas fa-check"></i>
                            </button>
                        </div>

                    </div>
                    <small class="text-muted mt-2 d-block">
                        <i class="fas fa-shield-alt me-1"></i>
                        Recomendado: combina mayúsculas, minúsculas, números y símbolos.
                    </small>
                </div>
            </div>

        </div>

        <!-- Columna lateral -->
        <div class="col-lg-4">

            <!-- Rol y acceso -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-shield-alt me-2"></i>Rol y Acceso
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Rol <span class="text-danger">*</span>
                        </label>
                        <?php
                        $roles = [
                            'administrador' => ['label' => 'Administrador', 'desc'  => 'Acceso total al sistema', 'badge' => 'danger'],
                            'gestor'        => ['label' => 'Gestor',        'desc'  => 'Crear y editar registros', 'badge' => 'warning'],
                            'consulta'      => ['label' => 'Consulta',      'desc'  => 'Solo lectura',              'badge' => 'info'],
                        ];
                        $rolActual = $usuario['rol'] ?? 'consulta';
                        foreach ($roles as $val => $r):
                        ?>
                            <div class="form-check mb-2 p-3 border rounded"
                                style="border-color:<?php echo $rolActual === $val ? 'var(--primary-color)' : '#dee2e6'; ?> !important;
                                    background:<?php echo $rolActual === $val ? 'rgba(44,90,160,.06)' : 'transparent'; ?>;">
                                <input class="form-check-input" type="radio"
                                    name="rol" id="rol_<?php echo $val; ?>"
                                    value="<?php echo $val; ?>"
                                    <?php echo $rolActual === $val ? 'checked' : ''; ?> required>
                                <label class="form-check-label w-100" for="rol_<?php echo $val; ?>">
                                    <span class="badge bg-<?php echo $r['badge']; ?> me-1">
                                        <?php echo $r['label']; ?>
                                    </span>
                                    <small class="text-muted d-block mt-1"><?php echo $r['desc']; ?></small>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-check form-switch mt-3">
                        <input class="form-check-input" type="checkbox" name="activo"
                            id="chkActivo"
                            <?php echo ($usuario['activo'] ?? 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label fw-semibold" for="chkActivo">
                            Usuario activo
                        </label>
                        <div class="text-muted" style="font-size:.8rem;">
                            Los usuarios inactivos no pueden iniciar sesión.
                        </div>
                    </div>

                </div>
            </div>

            <!-- Acciones -->
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>
                    <?php echo $esEdicion ? 'Guardar Cambios' : 'Crear Usuario'; ?>
                </button>
                <a href="<?php echo APP_URL; ?>/public/index.php?controller=usuarios&action=index"
                    class="btn btn-outline-secondary">
                    Cancelar
                </a>
            </div>

        </div>
    </div>

</form>

<?php
$content = ob_get_clean();

$scripts = <<<JS
<script>
function togglePwd(inputId, btn) {
    const el = document.getElementById(inputId);
    el.type  = el.type === 'password' ? 'text' : 'password';
    btn.querySelector('i').className = el.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}

function genPwd() {
    const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ23456789!@#\$';
    let p = '';
    for (let i = 0; i < 12; i++) p += chars[Math.floor(Math.random() * chars.length)];
    document.getElementById('pwdAutoGen').value = p;
}

function usarPwd() {
    const v = document.getElementById('pwdAutoGen').value;
    if (!v) { Swal.fire('Aviso', 'Primero genera una contraseña con 🎲', 'info'); return; }
    const el  = document.getElementById('inputPassword');
    el.value  = v;
    el.type   = 'text';
}

// Generar contraseña sugerida al cargar
genPwd();
</script>
JS;

require_once VIEWS_PATH . '/layouts/main.php';
?>