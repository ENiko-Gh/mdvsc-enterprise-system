<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Vista: Gestión de Usuarios
 * Ruta: app/views/usuarios/index.php
 */

ob_start();
?>

<!-- Flash messages -->
<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['flash_success'];
                                                unset($_SESSION['flash_success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['flash_error'];
                                                        unset($_SESSION['flash_error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="fas fa-users-cog me-2"></i>Gestión de Usuarios</h1>
        <small class="text-muted">Administración de accesos al sistema</small>
    </div>
    <a href="<?php echo APP_URL; ?>/public/index.php?controller=usuarios&action=crear"
        class="btn btn-primary">
        <i class="fas fa-user-plus me-2"></i>Nuevo Usuario
    </a>
</div>

<!-- Estadísticas -->
<?php if (!empty($stats)): ?>
    <div class="row mb-4">
        <?php
        $statCards = [
            ['label' => 'Total',           'val' => $stats['total'],    'icon' => 'fa-users',       'color' => 'primary'],
            ['label' => 'Activos',         'val' => $stats['activos'],  'icon' => 'fa-user-check',  'color' => 'success'],
            ['label' => 'Inactivos',       'val' => $stats['inactivos'], 'icon' => 'fa-user-slash',  'color' => 'secondary'],
            ['label' => 'Administradores', 'val' => $stats['admins'],   'icon' => 'fa-user-shield', 'color' => 'danger'],
            ['label' => 'Gestores',        'val' => $stats['gestores'], 'icon' => 'fa-user-tie',    'color' => 'warning'],
            ['label' => 'En línea',        'val' => $stats['en_linea'], 'icon' => 'fa-circle',      'color' => 'info'],
        ];
        foreach ($statCards as $s):
        ?>
            <div class="col-6 col-md-2 mb-3">
                <div class="stat-card card">
                    <div class="stat-icon text-<?php echo $s['color']; ?>">
                        <i class="fas <?php echo $s['icon']; ?>"></i>
                    </div>
                    <div class="stat-value"><?php echo (int)($s['val'] ?? 0); ?></div>
                    <div class="stat-label"><?php echo $s['label']; ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Tabla de usuarios -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list me-2"></i>Usuarios del Sistema
    </div>
    <div class="card-body">
        <table id="tablaUsuarios" class="table table-hover" style="width:100%">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Sesión</th>
                    <th>Último acceso</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $myId = (int)$_SESSION['user_id'];

                $rolBadge = [
                    'administrador' => '<span class="badge bg-danger">Administrador</span>',
                    'gestor'        => '<span class="badge bg-warning text-dark">Gestor</span>',
                    'consulta'      => '<span class="badge bg-info text-dark">Consulta</span>',
                ];

                foreach ($usuarios as $u):
                    $esMio  = ((int)$u['id_usuario'] === $myId);
                    $activo = (int)$u['activo'];
                ?>
                    <tr>
                        <!-- Nombre -->
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-avatar" style="width:36px;height:36px;font-size:.85rem;flex-shrink:0;">
                                    <?php echo strtoupper(mb_substr($u['nombre_completo'], 0, 1)); ?>
                                </div>
                                <div>
                                    <div class="fw-semibold">
                                        <?php echo htmlspecialchars($u['nombre_completo']); ?>
                                        <?php if ($esMio): ?>
                                            <span class="badge bg-success ms-1" style="font-size:.65rem;">Tú</span>
                                        <?php endif; ?>
                                    </div>
                                    <small class="text-muted">@<?php echo htmlspecialchars($u['username']); ?></small>
                                </div>
                            </div>
                        </td>
                        <!-- Email -->
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <!-- Rol -->
                        <td><?php echo $rolBadge[$u['rol']] ?? '<span class="badge bg-secondary">' . htmlspecialchars($u['rol']) . '</span>'; ?></td>
                        <!-- Estado -->
                        <td>
                            <?php if ($activo): ?>
                                <span class="badge bg-success">Activo</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Suspendido</span>
                            <?php endif; ?>
                        </td>
                        <!-- Sesión -->
                        <td>
                            <?php if ($u['estado_sesion'] === 'En línea'): ?>
                                <span class="badge bg-success">
                                    <i class="fas fa-circle me-1" style="font-size:.6rem;"></i>En línea
                                </span>
                            <?php else: ?>
                                <span class="text-muted small">Desconectado</span>
                            <?php endif; ?>
                        </td>
                        <!-- Último acceso -->
                        <td>
                            <small class="text-muted">
                                <?php echo $u['ultimo_acceso']
                                    ? date('d/m/Y H:i', strtotime($u['ultimo_acceso']))
                                    : '<em>Nunca</em>'; ?>
                            </small>
                        </td>
                        <!-- Acciones -->
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <!-- Editar -->
                                <a href="<?php echo APP_URL; ?>/public/index.php?controller=usuarios&action=editar&id=<?php echo $u['id_usuario']; ?>"
                                    class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Cambiar contraseña -->
                                <button class="btn btn-sm btn-outline-warning" title="Cambiar contraseña"
                                    onclick="abrirModalPassword(<?php echo $u['id_usuario']; ?>, '<?php echo htmlspecialchars($u['nombre_completo'], ENT_QUOTES); ?>')">
                                    <i class="fas fa-key"></i>
                                </button>

                                <?php if (!$esMio): ?>

                                    <!-- Activar / Suspender -->
                                    <?php if ($activo): ?>
                                        <button class="btn btn-sm btn-outline-secondary" title="Suspender"
                                            onclick="cambiarEstado(<?php echo $u['id_usuario']; ?>, 0, '<?php echo htmlspecialchars($u['nombre_completo'], ENT_QUOTES); ?>')">
                                            <i class="fas fa-pause-circle"></i>
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-success" title="Activar"
                                            onclick="cambiarEstado(<?php echo $u['id_usuario']; ?>, 1, '<?php echo htmlspecialchars($u['nombre_completo'], ENT_QUOTES); ?>')">
                                            <i class="fas fa-play-circle"></i>
                                        </button>
                                    <?php endif; ?>

                                    <!-- Revocar -->
                                    <button class="btn btn-sm btn-outline-dark" title="Revocar acceso"
                                        onclick="revocarAcceso(<?php echo $u['id_usuario']; ?>, '<?php echo htmlspecialchars($u['nombre_completo'], ENT_QUOTES); ?>')">
                                        <i class="fas fa-ban"></i>
                                    </button>

                                    <!-- Eliminar -->
                                    <button class="btn btn-sm btn-outline-danger" title="Eliminar"
                                        onclick="eliminarUsuario(<?php echo $u['id_usuario']; ?>, '<?php echo htmlspecialchars($u['nombre_completo'], ENT_QUOTES); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Cambiar Contraseña -->
<div class="modal fade" id="modalPassword" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header card-header">
                <h6 class="modal-title mb-0">
                    <i class="fas fa-key me-2"></i>Cambiar Contraseña
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3" id="pwdUsuarioNombre"></p>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nueva contraseña</label>
                    <div class="input-group">
                        <input type="password" id="pwdNueva" class="form-control"
                            placeholder="Mínimo 8 caracteres">
                        <button class="btn btn-outline-secondary" type="button"
                            onclick="togglePwd('pwdNueva', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Repetir contraseña</label>
                    <input type="password" id="pwdRepetir" class="form-control"
                        placeholder="Repite la contraseña">
                </div>
                <div class="input-group">
                    <input type="text" id="pwdGenerada" class="form-control form-control-sm"
                        placeholder="Generador automático" readonly>
                    <button class="btn btn-sm btn-outline-secondary" onclick="generarPassword()">
                        <i class="fas fa-dice"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-primary" onclick="usarGenerada()">
                        Usar
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                    Cancelar
                </button>
                <button type="button" class="btn btn-primary btn-sm" onclick="guardarPassword()">
                    <i class="fas fa-save me-1"></i>Guardar
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

$scripts = <<<JS
<script>
// DataTable
$('#tablaUsuarios').DataTable({
    order: [[0, 'asc']],
    columnDefs: [{ orderable: false, targets: 6 }]
});

// ── Cambiar estado (activar/suspender) ──────────────────────
function cambiarEstado(id, estado, nombre) {
    const accion = estado === 1 ? 'activar' : 'suspender';
    Swal.fire({
        title: '¿' + accion.charAt(0).toUpperCase() + accion.slice(1) + ' usuario?',
        text: nombre,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, ' + accion,
        cancelButtonText: 'Cancelar',
        confirmButtonColor: estado === 1 ? '#28a745' : '#6c757d'
    }).then(result => {
        if (!result.isConfirmed) return;
        fetch('<?php echo APP_URL; ?>/public/index.php?controller=usuarios&action=cambiarEstado&id=' + id + '&estado=' + estado)
            .then(r => r.json())
            .then(data => {
                Swal.fire({icon: data.success ? 'success' : 'error', title: data.message, timer: 1500, showConfirmButton: false})
                    .then(() => location.reload());
            });
    });
}

// ── Revocar acceso ──────────────────────────────────────────
function revocarAcceso(id, nombre) {
    Swal.fire({
        title: 'Revocar acceso',
        html: '<strong>' + nombre + '</strong><br><small class="text-muted">El usuario no podrá iniciar sesión.</small>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, revocar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#343a40'
    }).then(result => {
        if (!result.isConfirmed) return;
        fetch('<?php echo APP_URL; ?>/public/index.php?controller=usuarios&action=cambiarEstado&id=' + id + '&estado=0')
            .then(r => r.json())
            .then(data => {
                Swal.fire({icon: data.success ? 'success' : 'error', title: data.message, timer: 1500, showConfirmButton: false})
                    .then(() => location.reload());
            });
    });
}

// ── Eliminar usuario ────────────────────────────────────────
function eliminarUsuario(id, nombre) {
    Swal.fire({
        title: 'Eliminar usuario',
        html: '<strong>' + nombre + '</strong><br><small class="text-danger">Esta acción no se puede deshacer.</small>',
        icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#dc3545'
    }).then(result => {
        if (!result.isConfirmed) return;
        fetch('<?php echo APP_URL; ?>/public/index.php?controller=usuarios&action=eliminar&id=' + id)
            .then(r => r.json())
            .then(data => {
                Swal.fire({icon: data.success ? 'success' : 'error', title: data.message, timer: 1500, showConfirmButton: false})
                    .then(() => location.reload());
            });
    });
}

// ── Modal contraseña ────────────────────────────────────────
let pwdUserId = null;

function abrirModalPassword(id, nombre) {
    pwdUserId = id;
    document.getElementById('pwdUsuarioNombre').textContent = 'Usuario: ' + nombre;
    document.getElementById('pwdNueva').value    = '';
    document.getElementById('pwdRepetir').value  = '';
    generarPassword();
    new bootstrap.Modal(document.getElementById('modalPassword')).show();
}

function togglePwd(inputId, btn) {
    const el = document.getElementById(inputId);
    el.type  = el.type === 'password' ? 'text' : 'password';
    btn.querySelector('i').className = el.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}

function generarPassword() {
    const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ23456789!@#\$';
    let p = '';
    for (let i = 0; i < 12; i++) p += chars[Math.floor(Math.random() * chars.length)];
    document.getElementById('pwdGenerada').value = p;
}

function usarGenerada() {
    const v = document.getElementById('pwdGenerada').value;
    document.getElementById('pwdNueva').value   = v;
    document.getElementById('pwdNueva').type    = 'text';
    document.getElementById('pwdRepetir').value = v;
}

function guardarPassword() {
    const nueva   = document.getElementById('pwdNueva').value;
    const repetir = document.getElementById('pwdRepetir').value;

    if (nueva.length < 8) {
        Swal.fire('Error', 'La contraseña debe tener al menos 8 caracteres', 'error');
        return;
    }
    if (nueva !== repetir) {
        Swal.fire('Error', 'Las contraseñas no coinciden', 'error');
        return;
    }

    const formData = new FormData();
    formData.append('id',               pwdUserId);
    formData.append('nueva_password',   nueva);
    formData.append('repetir_password', repetir);

    fetch('<?php echo APP_URL; ?>/public/index.php?controller=usuarios&action=cambiarPassword', {
        method: 'POST',
        body:   formData
    })
    .then(r => r.json())
    .then(data => {
        bootstrap.Modal.getInstance(document.getElementById('modalPassword')).hide();
        Swal.fire({icon: data.success ? 'success' : 'error', title: data.message, timer: 1500, showConfirmButton: false});
    });
}
</script>
JS;

require_once VIEWS_PATH . '/layouts/main.php';
?>