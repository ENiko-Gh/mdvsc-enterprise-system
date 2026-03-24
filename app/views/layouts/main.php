<?php

/**
 * app/views/layouts/main.php
 * Layout principal del dashboard — con sistema de idiomas ES / EN
 *
 * El idioma se guarda en $_SESSION['dash_lang'] para que persista
 * entre páginas sin depender de la URL.
 * El toggle aparece en el top-navbar junto al nombre del usuario.
 */

// ── Detectar y guardar idioma ─────────────────────────────────────
if (isset($_GET['dash_lang']) && in_array($_GET['dash_lang'], ['es', 'en'])) {
    $_SESSION['dash_lang'] = $_GET['dash_lang'];
}
$dl = $_SESSION['dash_lang'] ?? 'en'; // Default: inglés para empleados

// ── Traducciones del layout (sidebar + top-navbar) ────────────────
$dlt = [
    'es' => [
        'system_title'   => 'Sistema de Gestión',
        'dashboard'      => 'Dashboard',
        'personal'       => 'Personal',
        'terapeutas'     => 'Terapeutas',
        'citas'          => 'Citas',
        'servicios'      => 'Servicios',
        'visitantes'     => 'Visitantes',
        'blog'           => 'Blog',
        'comentarios'    => 'Comentarios',
        'cvs'            => 'CVs Recibidos',
        'reportes'       => 'Reportes',
        'usuarios'       => 'Usuarios',
        'ver_sitio'      => 'Ver Sitio Web',
        'ver_sitio_tip'  => 'Cierra tu sesión y abre el sitio público',
        'cerrar_sesion'  => 'Cerrar Sesión',
        'date_locale'    => 'es_ES',
        'lang_label'     => '🇺🇸 EN',
        'lang_title'     => 'Switch to English',
        'lang_switch'    => 'en',
    ],
    'en' => [
        'system_title'   => 'Management System',
        'dashboard'      => 'Dashboard',
        'personal'       => 'Staff',
        'terapeutas'     => 'Therapists',
        'citas'          => 'Appointments',
        'servicios'      => 'Services',
        'visitantes'     => 'Visitors',
        'blog'           => 'Blog',
        'comentarios'    => 'Comments',
        'cvs'            => 'Received CVs',
        'reportes'       => 'Reports',
        'usuarios'       => 'Users',
        'ver_sitio'      => 'View Website',
        'ver_sitio_tip'  => 'Log out and open the public site',
        'cerrar_sesion'  => 'Sign Out',
        'date_locale'    => 'en_US',
        'lang_label'     => '🇪🇸 ES',
        'lang_title'     => 'Cambiar a Español',
        'lang_switch'    => 'es',
    ],
];
$T = $dlt[$dl]; // Traducciones activas

// URL de la página actual sin el parámetro dash_lang
$currentUrl = strtok($_SERVER['REQUEST_URI'], '?');
$queryParams = $_GET;
unset($queryParams['dash_lang']);
$queryString = http_build_query($queryParams);
$baseUrl = $currentUrl . ($queryString ? '?' . $queryString . '&' : '?');
$langToggleUrl = $baseUrl . 'dash_lang=' . $T['lang_switch'];
?>
<!DOCTYPE html>
<html lang="<?php echo $dl; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $title ?? 'Milagro de Vida'; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/public/css/style.css">

    <style>
        :root {
            --primary-color: #2c5aa0;
            --secondary-color: #4a90e2;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
        }

        /* ── Sidebar ── */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, #1a3d6b 100%);
            color: white;
            padding: 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 20px;
            background: rgba(0, 0, 0, 0.2);
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h3 {
            font-size: 1.3rem;
            font-weight: bold;
            margin: 0;
            color: white;
        }

        .sidebar-header p {
            font-size: 0.85rem;
            margin: 5px 0 0 0;
            opacity: 0.8;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 2px 10px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-weight: 600;
        }

        .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 10px;
        }

        /* ── Content ── */
        .content-wrapper {
            padding: 25px;
        }

        .top-navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 15px 25px;
            margin-bottom: 25px;
            border-radius: 8px;
        }

        /* ── Cards ── */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            font-weight: 600;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
        }

        .stat-card .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .stat-card .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
        }

        .btn-primary:hover {
            background: #1a3d6b;
        }

        .badge-status {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.85rem;
        }

        .table {
            background: white;
        }

        .table thead th {
            background: var(--light-color);
            color: var(--dark-color);
            font-weight: 600;
            border-bottom: 2px solid var(--primary-color);
        }

        .alert {
            border-radius: 8px;
            border: none;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* ── Botón de idioma en top-navbar ── */
        .lang-dash-btn {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .35rem .85rem;
            border-radius: 20px;
            border: 1.5px solid var(--primary-color);
            background: white;
            color: var(--primary-color);
            font-size: .8rem;
            font-weight: 700;
            text-decoration: none;
            transition: all .2s;
            white-space: nowrap;
        }

        .lang-dash-btn:hover {
            background: var(--primary-color);
            color: white;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: absolute;
                z-index: 1000;
                transform: translateX(-100%);
                transition: transform 0.3s;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .lang-dash-btn span {
                display: none;
            }

            /* Solo bandera en móvil */
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">

            <!-- ══════════ SIDEBAR ══════════ -->
            <div class="col-md-2 sidebar" id="sidebar">
                <div class="sidebar-header">
                    <h3><i class="fas fa-heart"></i> Milagro de Vida</h3>
                    <p><?php echo $T['system_title']; ?></p>
                </div>

                <nav class="nav flex-column mt-3">

                    <a class="nav-link" href="<?php echo APP_URL; ?>/public/index.php?controller=dashboard&action=index">
                        <i class="fas fa-home"></i> <?php echo $T['dashboard']; ?>
                    </a>

                    <a class="nav-link" href="<?php echo APP_URL; ?>/public/index.php?controller=Personal&action=index">
                        <i class="fas fa-users"></i> <?php echo $T['personal']; ?>
                    </a>

                    <a class="nav-link" href="<?php echo APP_URL; ?>/public/index.php?controller=terapeutas&action=index">
                        <i class="fas fa-user-md"></i> <?php echo $T['terapeutas']; ?>
                    </a>

                    <a class="nav-link" href="<?php echo APP_URL; ?>/public/index.php?controller=citas&action=index">
                        <i class="fas fa-calendar-alt"></i> <?php echo $T['citas']; ?>
                    </a>

                    <a class="nav-link" href="<?php echo APP_URL; ?>/public/index.php?controller=servicios&action=index">
                        <i class="fas fa-hands-helping"></i> <?php echo $T['servicios']; ?>
                    </a>

                    <?php if (in_array($_SESSION['user_role'] ?? '', [ROLE_ADMIN, ROLE_GESTOR])): ?>
                        <a class="nav-link" href="<?php echo APP_URL; ?>/public/index.php?controller=visitantes&action=index">
                            <i class="fas fa-user-plus"></i> <?php echo $T['visitantes']; ?>
                        </a>
                    <?php endif; ?>

                    <?php if (in_array($_SESSION['user_role'] ?? '', [ROLE_ADMIN, ROLE_GESTOR])): ?>
                        <a class="nav-link" href="<?php echo APP_URL; ?>/public/index.php?controller=blog&action=index">
                            <i class="fas fa-newspaper"></i> <?php echo $T['blog']; ?>
                        </a>
                    <?php endif; ?>

                    <?php if (in_array($_SESSION['user_role'] ?? '', [ROLE_ADMIN, ROLE_GESTOR])): ?>
                        <a class="nav-link" href="<?php echo APP_URL; ?>/public/index.php?controller=comentarios&action=index">
                            <i class="fas fa-comments"></i> <?php echo $T['comentarios']; ?>
                        </a>
                    <?php endif; ?>

                    <?php if (in_array($_SESSION['user_role'] ?? '', [ROLE_ADMIN, ROLE_GESTOR])): ?>
                        <a class="nav-link" href="<?php echo APP_URL; ?>/public/index.php?controller=dashboard&action=cvs">
                            <i class="fas fa-file-pdf"></i> <?php echo $T['cvs']; ?>
                            <span class="badge bg-danger ms-2" id="cvsBadgeMenu" style="font-size:.65rem;">0</span>
                        </a>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === ROLE_ADMIN): ?>
                        <a class="nav-link" href="<?php echo APP_URL; ?>/public/index.php?controller=reportes&action=index">
                            <i class="fas fa-chart-bar"></i> <?php echo $T['reportes']; ?>
                        </a>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === ROLE_ADMIN): ?>
                        <a class="nav-link" href="<?php echo APP_URL; ?>/public/index.php?controller=usuarios&action=index">
                            <i class="fas fa-users-cog"></i> <?php echo $T['usuarios']; ?>
                        </a>
                    <?php endif; ?>

                    <hr style="border-color: rgba(255,255,255,0.2);">

                    <a class="nav-link"
                        href="<?php echo APP_URL; ?>/public/ver_sitio.php"
                        title="<?php echo $T['ver_sitio_tip']; ?>">
                        <i class="fas fa-globe"></i> <?php echo $T['ver_sitio']; ?>
                    </a>

                    <a class="nav-link" href="<?php echo APP_URL; ?>/public/index.php?controller=auth&action=logout">
                        <i class="fas fa-sign-out-alt"></i> <?php echo $T['cerrar_sesion']; ?>
                    </a>

                </nav>
            </div>
            <!-- /SIDEBAR -->

            <!-- ══════════ CONTENIDO PRINCIPAL ══════════ -->
            <div class="col-md-10 content-wrapper">
                <div class="top-navbar">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-link d-md-none p-0" id="sidebarToggle">
                                <i class="fas fa-bars"></i>
                            </button>
                            <span class="text-muted" style="font-size:.9rem;">
                                <?php
                                // Fecha en el idioma seleccionado
                                if ($dl === 'en') {
                                    echo date('l, F j, Y');
                                } else {
                                    $dias   = [
                                        'Sunday' => 'Domingo',
                                        'Monday' => 'Lunes',
                                        'Tuesday' => 'Martes',
                                        'Wednesday' => 'Miércoles',
                                        'Thursday' => 'Jueves',
                                        'Friday' => 'Viernes',
                                        'Saturday' => 'Sábado'
                                    ];
                                    $meses  = [
                                        'January' => 'Enero',
                                        'February' => 'Febrero',
                                        'March' => 'Marzo',
                                        'April' => 'Abril',
                                        'May' => 'Mayo',
                                        'June' => 'Junio',
                                        'July' => 'Julio',
                                        'August' => 'Agosto',
                                        'September' => 'Septiembre',
                                        'October' => 'Octubre',
                                        'November' => 'Noviembre',
                                        'December' => 'Diciembre'
                                    ];
                                    $dia    = $dias[date('l')]   ?? date('l');
                                    $mes    = $meses[date('F')]  ?? date('F');
                                    echo "$dia, " . date('d') . " de $mes de " . date('Y');
                                }
                                ?>
                            </span>
                        </div>

                        <div class="user-menu">
                            <!-- ── Toggle de idioma ── -->
                            <a href="<?php echo htmlspecialchars($langToggleUrl); ?>"
                                class="lang-dash-btn"
                                title="<?php echo $T['lang_title']; ?>">
                                <?php echo $T['lang_label']; ?>
                                <span><?php echo $dl === 'en' ? 'Español' : 'English'; ?></span>
                            </a>

                            <div>
                                <strong><?php echo $_SESSION['user_name'] ?? ($dl === 'en' ? 'User' : 'Usuario'); ?></strong><br>
                                <small class="text-muted"><?php echo ucfirst($_SESSION['user_role'] ?? ''); ?></small>
                            </div>
                            <div class="user-avatar">
                                <?php echo strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php echo $content ?? ''; ?>
            </div>
            <!-- /CONTENIDO -->

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?php echo APP_URL; ?>/public/js/main.js"></script>

    <script>
        // Sidebar toggle (móvil)
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });

        // Marcar enlace activo
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.href === window.location.href) link.classList.add('active');
        });

        // DataTables en el idioma correcto
        <?php $dtLangUrl = $dl === 'en'
            ? '//cdn.datatables.net/plug-ins/1.13.6/i18n/en-GB.json'
            : '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json';
        ?>
        $.extend(true, $.fn.dataTable.defaults, {
            language: {
                url: '<?php echo $dtLangUrl; ?>'
            }
        });
    </script>

    <?php echo $scripts ?? ''; ?>
</body>

</html>