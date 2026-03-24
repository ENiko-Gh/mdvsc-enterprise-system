<?php

/**
 * app/views/dashboard/index.php
 * Panel de Control — Bilingüe ES / EN
 */

// Tomar idioma de la sesión (seteado por main.php)
$dl = $_SESSION['dash_lang'] ?? 'en';

// ── Traducciones de esta vista ────────────────────────────────────
$T = [
    'es' => [
        'title'                => 'Dashboard',
        'subtitle'             => 'Panel de Control',
        'active_staff'         => 'Personal Activos',
        'therapists'           => 'Terapeutas',
        'appointments_today'   => 'Citas Hoy',
        'active_services'      => 'Servicios Activos',
        'appointments_today_h' => 'Citas de Hoy',
        'upcoming'             => 'Próximas Citas',
        'recent_activity'      => 'Actividad Reciente',
        'time'                 => 'Hora',
        'staff'                => 'Personal',
        'therapist'            => 'Terapeuta',
        'service'              => 'Servicio',
        'status'               => 'Estado',
        'no_appointments'      => 'No hay citas programadas para hoy',
        'no_upcoming'          => 'No hay citas próximas',
        'pending_visitors'     => 'Visitantes Pendientes',
        'pending'              => 'pendientes',
        'name'                 => 'Nombre',
        'email'                => 'Email',
        'phone'                => 'Teléfono',
        'interest'             => 'Servicio interés',
        'date'                 => 'Fecha',
        'action'               => 'Acción',
        'view'                 => 'Ver',
        'view_all'             => 'Ver todos',
        'disability_chart'     => 'Distribución por Tipo de Discapacidad',
        'services_chart'       => 'Servicios Más Demandados',
        'financial_summary'    => 'Resumen Financiero del Mes',
        'total_income'         => 'Ingresos Totales',
        'insurance_covered'    => 'Cubierto por Seguros',
        'copays'               => 'Copagos',
        'enrollments'          => 'Inscripciones',
        'system'               => 'Sistema',
    ],
    'en' => [
        'title'                => 'Dashboard',
        'subtitle'             => 'Control Panel',
        'active_staff'         => 'Active Staff',
        'therapists'           => 'Therapists',
        'appointments_today'   => 'Appointments Today',
        'active_services'      => 'Active Services',
        'appointments_today_h' => "Today's Appointments",
        'upcoming'             => 'Upcoming Appointments',
        'recent_activity'      => 'Recent Activity',
        'time'                 => 'Time',
        'staff'                => 'Staff',
        'therapist'            => 'Therapist',
        'service'              => 'Service',
        'status'               => 'Status',
        'no_appointments'      => 'No appointments scheduled for today',
        'no_upcoming'          => 'No upcoming appointments',
        'pending_visitors'     => 'Pending Visitors',
        'pending'              => 'pending',
        'name'                 => 'Name',
        'email'                => 'Email',
        'phone'                => 'Phone',
        'interest'             => 'Service of interest',
        'date'                 => 'Date',
        'action'               => 'Action',
        'view'                 => 'View',
        'view_all'             => 'View all',
        'disability_chart'     => 'Distribution by Disability Type',
        'services_chart'       => 'Most Requested Services',
        'financial_summary'    => 'Monthly Financial Summary',
        'total_income'         => 'Total Income',
        'insurance_covered'    => 'Covered by Insurance',
        'copays'               => 'Copays',
        'enrollments'          => 'Enrollments',
        'system'               => 'System',
    ],
][$dl];

$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-home"></i> <?php echo $T['title']; ?>
            <small class="text-muted">- <?php echo $T['subtitle']; ?></small>
        </h2>
    </div>
</div>

<!-- Alertas -->
<?php if (!empty($alertas)): ?>
    <div class="row mb-4">
        <div class="col-12">
            <?php foreach ($alertas as $alerta): ?>
                <div class="alert alert-<?= $alerta['tipo'] ?> alert-dismissible fade show" role="alert">
                    <i class="fas <?= $alerta['icono'] ?>"></i> <?= $alerta['mensaje'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Estadísticas principales -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-icon text-primary"><i class="fas fa-users"></i></div>
            <div class="stat-value"><?= $estadisticas['total_pacientes'] ?></div>
            <div class="stat-label"><?php echo $T['active_staff']; ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-icon text-success"><i class="fas fa-user-md"></i></div>
            <div class="stat-value"><?= $estadisticas['total_terapeutas'] ?></div>
            <div class="stat-label"><?php echo $T['therapists']; ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-icon text-info"><i class="fas fa-calendar-check"></i></div>
            <div class="stat-value"><?= $estadisticas['citas_hoy'] ?></div>
            <div class="stat-label"><?php echo $T['appointments_today']; ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-icon text-warning"><i class="fas fa-hands-helping"></i></div>
            <div class="stat-value"><?= $estadisticas['servicios_activos'] ?></div>
            <div class="stat-label"><?php echo $T['active_services']; ?></div>
        </div>
    </div>
</div>

<!-- Citas del día y próximas -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-calendar-day"></i> <?php echo $T['appointments_today_h']; ?>
            </div>
            <div class="card-body" style="max-height:400px; overflow-y:auto;">
                <?php if (!empty($citas_hoy)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th><?php echo $T['time']; ?></th>
                                    <th><?php echo $T['staff']; ?></th>
                                    <th><?php echo $T['therapist']; ?></th>
                                    <th><?php echo $T['service']; ?></th>
                                    <th><?php echo $T['status']; ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($citas_hoy as $cita): ?>
                                    <tr>
                                        <td><strong><?= date('H:i', strtotime($cita['hora_inicio'])) ?></strong>-<?= date('H:i', strtotime($cita['hora_fin'])) ?></td>
                                        <td><i class="fas fa-user"></i> <?= htmlspecialchars($cita['Personal']) ?><br><small><?= $cita['codigo_paciente'] ?></small></td>
                                        <td><i class="fas fa-user-md"></i> <?= htmlspecialchars($cita['terapeuta']) ?></td>
                                        <td><small><?= htmlspecialchars($cita['servicio']) ?></small></td>
                                        <td><span class="badge <?= $badgeClass[$cita['estado_cita']] ?? 'bg-secondary' ?>"><?= ucfirst($cita['estado_cita']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-center text-muted"><?php echo $T['no_appointments']; ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <i class="fas fa-clock"></i> <?php echo $T['upcoming']; ?>
            </div>
            <div class="card-body" style="max-height:300px; overflow-y:auto;">
                <?php if (!empty($proximas_citas)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($proximas_citas as $cita): ?>
                            <li class="list-group-item px-0">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong><?= htmlspecialchars($cita['Personal']) ?></strong><br>
                                        <small>
                                            <i class="fas fa-calendar"></i> <?= date('d/m/Y', strtotime($cita['fecha_cita'])) ?>
                                            <i class="fas fa-clock"></i> <?= date('H:i', strtotime($cita['hora_inicio'])) ?>
                                        </small>
                                    </div>
                                    <span class="badge bg-info"><?= $cita['estado_cita'] ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted text-center"><?php echo $T['no_upcoming']; ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Actividad reciente — solo admin -->
        <?php if ($_SESSION['user_role'] === ROLE_ADMIN && !empty($actividad_reciente)): ?>
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-history"></i> <?php echo $T['recent_activity']; ?>
                </div>
                <div class="card-body" style="max-height:300px; overflow-y:auto;">
                    <ul class="list-group list-group-flush">
                        <?php foreach (array_slice($actividad_reciente, 0, 5) as $log): ?>
                            <li class="list-group-item px-0">
                                <small>
                                    <strong><?= $log['accion'] ?></strong>
                                    <?= $log['tabla_afectada'] ? "- {$log['tabla_afectada']}" : '' ?><br>
                                    <span class="text-muted">
                                        <?= $log['usuario'] ?? $T['system'] ?> - <?= date('d/m H:i', strtotime($log['fecha_accion'])) ?>
                                    </span>
                                </small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Visitantes pendientes — admin y gestor -->
<?php if (in_array($_SESSION['user_role'] ?? '', [ROLE_ADMIN, ROLE_GESTOR]) && !empty($visitantes_pendientes)): ?>
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-plus"></i> <?php echo $T['pending_visitors']; ?>
                    <span class="badge bg-warning float-end">
                        <?= $total_visitantes_pendientes ?? 0 ?> <?php echo $T['pending']; ?>
                    </span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th><?php echo $T['name']; ?></th>
                                    <th><?php echo $T['email']; ?></th>
                                    <th><?php echo $T['phone']; ?></th>
                                    <th><?php echo $T['interest']; ?></th>
                                    <th><?php echo $T['date']; ?></th>
                                    <th><?php echo $T['action']; ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($visitantes_pendientes as $v): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($v['nombre']) ?></td>
                                        <td><?= htmlspecialchars($v['email']) ?></td>
                                        <td><?= htmlspecialchars($v['telefono']) ?></td>
                                        <td><?= htmlspecialchars($v['servicio_interes'] ?? '') ?></td>
                                        <td><?= date('d/m/Y', strtotime($v['fecha_registro'])) ?></td>
                                        <td>
                                            <a href="index.php?controller=visitantes&action=ver&id=<?= $v['id'] ?>"
                                                class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i> <?php echo $T['view']; ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end">
                        <a href="index.php?controller=visitantes&action=index"
                            class="btn btn-sm btn-outline-primary">
                            <?php echo $T['view_all']; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Gráficos y financiero — solo admin -->
<?php if ($_SESSION['user_role'] === ROLE_ADMIN): ?>
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-pie"></i> <?php echo $T['disability_chart']; ?>
                </div>
                <div class="card-body"><canvas id="chartDiscapacidades" height="200"></canvas></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-bar"></i> <?php echo $T['services_chart']; ?>
                </div>
                <div class="card-body"><canvas id="chartServicios" height="200"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-dollar-sign"></i> <?php echo $T['financial_summary']; ?>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <h3 class="text-success">$<?= number_format($ingresos_mes['total'] ?? 0, 2) ?></h3>
                            <p class="text-muted"><?php echo $T['total_income']; ?></p>
                        </div>
                        <div class="col-md-4">
                            <h3 class="text-primary">$<?= number_format($ingresos_mes['seguros'] ?? 0, 2) ?></h3>
                            <p class="text-muted"><?php echo $T['insurance_covered']; ?></p>
                        </div>
                        <div class="col-md-4">
                            <h3 class="text-info">$<?= number_format($ingresos_mes['copagos'] ?? 0, 2) ?></h3>
                            <p class="text-muted"><?php echo $T['copays']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    $chartDiscapacidadesLabels = !empty($distribucion_discapacidades) ? json_encode(array_column($distribucion_discapacidades, 'tipo_discapacidad')) : '[]';
    $chartDiscapacidadesData   = !empty($distribucion_discapacidades) ? json_encode(array_column($distribucion_discapacidades, 'cantidad')) : '[]';
    $chartServiciosLabels      = !empty($servicios_demandados) ? json_encode(array_map(fn($s) => substr($s['servicio'], 0, 30) . '...', $servicios_demandados)) : '[]';
    $chartServiciosData        = !empty($servicios_demandados) ? json_encode(array_column($servicios_demandados, 'inscripciones')) : '[]';
    $enrollLabel = $T['enrollments'];

    $scripts = '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
if(document.getElementById("chartDiscapacidades")){
    new Chart("chartDiscapacidades",{
        type:"pie",
        data:{ labels:' . $chartDiscapacidadesLabels . ', datasets:[{ data:' . $chartDiscapacidadesData . ', backgroundColor:["#2c5aa0","#4a90e2","#28a745","#ffc107","#dc3545","#17a2b8","#6c757d","#fd7e14"] }] },
        options:{ responsive:true, plugins:{ legend:{ position:"right" } } }
    });
}
if(document.getElementById("chartServicios")){
    new Chart("chartServicios",{
        type:"bar",
        data:{ labels:' . $chartServiciosLabels . ', datasets:[{ label:"' . $enrollLabel . '", data:' . $chartServiciosData . ', backgroundColor:"#2c5aa0" }] },
        options:{ responsive:true, scales:{ y:{ beginAtZero:true } } }
    });
}
</script>';
    ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>