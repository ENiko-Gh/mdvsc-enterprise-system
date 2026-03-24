<?php

/**
 * app/views/dashboard/cvs.php
 * Panel de CVs / Received Resumes — Bilingüe ES / EN
 */

if (!in_array($_SESSION['user_role'] ?? '', [ROLE_ADMIN, ROLE_GESTOR])) {
    header('Location: ' . APP_URL . '/public/index.php?controller=dashboard&action=index');
    exit;
}

$dl = $_SESSION['dash_lang'] ?? 'en';

$T = [
    'es' => [
        'header_title'    => 'CVs Recibidos',
        'header_sub'      => 'Solicitudes de empleo recibidas desde la página web',
        'refresh'         => 'Actualizar',
        'all'             => 'Todos',
        'pending'         => 'Pendiente',
        'reviewed'        => 'Revisado',
        'interview'       => 'Entrevista',
        'rejected'        => 'Rechazado',
        'hired'           => 'Contratado',
        'loading'         => 'Cargando solicitudes...',
        'loading_short'   => 'Cargando...',
        'no_apps'         => 'No hay solicitudes',
        'no_apps_filter'  => 'No hay solicitudes con este estado',
        'view_cv'         => 'Ver CV',
        'delete'          => 'Eliminar',
        'management'      => 'Gestión',
        'status_label'    => 'Estado:',
        'internal_notes'  => 'Notas internas:',
        'notes_ph'        => 'Observaciones, fecha de entrevista...',
        'save_status'     => 'Guardar Estado',
        'saved'           => '¡Guardado!',
        'download_pdf'    => 'Descargar PDF',
        'confirm_delete'  => '¿Eliminar la solicitud de %s %s?\nTambién se eliminará el archivo PDF.',
        'error'           => 'Error',
    ],
    'en' => [
        'header_title'    => 'Received Resumes',
        'header_sub'      => 'Job applications received from the website',
        'refresh'         => 'Refresh',
        'all'             => 'All',
        'pending'         => 'Pending',
        'reviewed'        => 'Reviewed',
        'interview'       => 'Interview',
        'rejected'        => 'Rejected',
        'hired'           => 'Hired',
        'loading'         => 'Loading applications...',
        'loading_short'   => 'Loading...',
        'no_apps'         => 'No applications found',
        'no_apps_filter'  => 'No applications with this status',
        'view_cv'         => 'View CV',
        'delete'          => 'Delete',
        'management'      => 'Management',
        'status_label'    => 'Status:',
        'internal_notes'  => 'Internal notes:',
        'notes_ph'        => 'Observations, interview date...',
        'save_status'     => 'Save Status',
        'saved'           => 'Saved!',
        'download_pdf'    => 'Download PDF',
        'confirm_delete'  => 'Delete application from %s %s?\nThe PDF file will also be removed.',
        'error'           => 'Error',
    ],
][$dl];

// API URL
$proto  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'];
$base   = defined('APP_URL') ? APP_URL : $proto . '://' . $host;
$apiUrl = $base . '/public/empleo_api.php';

$content = ob_start();
?>

<style>
    :root {
        --cv-primary: #2c5aa0;
        --cv-primary-dark: #1a3d6b;
    }

    .cv-section-header {
        background: linear-gradient(135deg, var(--cv-primary-dark), var(--cv-primary));
        color: #fff;
        padding: 1.25rem 1.5rem;
        border-radius: 10px;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem;
    }

    .cv-section-header h4 {
        margin: 0;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .filtros-bar {
        display: flex;
        gap: .5rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }

    .filtro-btn {
        padding: .3rem .85rem;
        border-radius: 20px;
        border: 1.5px solid #dee2e6;
        background: #fff;
        font-size: .78rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s;
        color: #6c757d;
    }

    .filtro-btn:hover,
    .filtro-btn.active {
        background: var(--cv-primary);
        color: #fff;
        border-color: var(--cv-primary);
    }

    .filtro-btn.f-pendiente.active {
        background: #f59e0b;
        border-color: #f59e0b;
    }

    .filtro-btn.f-revisado.active {
        background: #3b82f6;
        border-color: #3b82f6;
    }

    .filtro-btn.f-entrevista.active {
        background: #8b5cf6;
        border-color: #8b5cf6;
    }

    .filtro-btn.f-rechazado.active {
        background: #ef4444;
        border-color: #ef4444;
    }

    .filtro-btn.f-contratado.active {
        background: #10b981;
        border-color: #10b981;
    }

    .cv-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: .9rem 1.1rem;
        margin-bottom: .75rem;
        display: flex;
        align-items: flex-start;
        gap: .875rem;
        transition: all .2s;
    }

    .cv-card:hover {
        box-shadow: 0 6px 18px rgba(0, 0, 0, .09);
        transform: translateY(-2px);
    }

    .cv-avatar {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        flex-shrink: 0;
        background: linear-gradient(135deg, var(--cv-primary-dark), var(--cv-primary));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .95rem;
        font-weight: 700;
        color: #fff;
    }

    .cv-info {
        flex: 1;
        min-width: 0;
    }

    .cv-name {
        font-weight: 700;
        color: var(--cv-primary-dark);
        font-size: .92rem;
        margin-bottom: .1rem;
    }

    .cv-cargo {
        color: var(--cv-primary);
        font-size: .79rem;
        font-weight: 600;
        margin-bottom: .25rem;
    }

    .cv-meta {
        font-size: .73rem;
        color: #6c757d;
        display: flex;
        flex-wrap: wrap;
        gap: .45rem;
    }

    .cv-meta span {
        display: flex;
        align-items: center;
        gap: .22rem;
    }

    .cv-estado {
        display: inline-flex;
        align-items: center;
        gap: .28rem;
        padding: .18rem .6rem;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .cv-estado.pendiente {
        background: #fef3c7;
        color: #92400e;
    }

    .cv-estado.revisado {
        background: #dbeafe;
        color: #1e40af;
    }

    .cv-estado.entrevista {
        background: #ede9fe;
        color: #5b21b6;
    }

    .cv-estado.rechazado {
        background: #fee2e2;
        color: #991b1b;
    }

    .cv-estado.contratado {
        background: #d1fae5;
        color: #065f46;
    }

    .cv-actions {
        display: flex;
        flex-direction: column;
        gap: .3rem;
        align-items: flex-end;
        flex-shrink: 0;
    }

    .cv-btn {
        padding: .25rem .6rem;
        border-radius: 7px;
        font-size: .73rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: .28rem;
        transition: all .15s;
        white-space: nowrap;
    }

    .cv-btn-ver {
        background: #dbeafe;
        color: #1e40af;
    }

    .cv-btn-ver:hover {
        background: #3b82f6;
        color: #fff;
    }

    .cv-btn-del {
        background: #fee2e2;
        color: #991b1b;
    }

    .cv-btn-del:hover {
        background: #ef4444;
        color: #fff;
    }

    .cv-empty {
        text-align: center;
        padding: 2.5rem 1rem;
        color: #adb5bd;
    }

    .cv-empty i {
        font-size: 2rem;
        opacity: .3;
        display: block;
        margin-bottom: .6rem;
    }

    #modalVerCV .modal-content {
        border-radius: 16px;
        overflow: hidden;
        border: none;
    }

    #modalVerCV .modal-header {
        background: linear-gradient(135deg, var(--cv-primary-dark), var(--cv-primary));
        border: none;
        padding: 1.1rem 1.4rem;
    }

    #modalVerCV iframe {
        width: 100%;
        height: 68vh;
        border: none;
        display: block;
    }

    .side-panel {
        width: 240px;
        flex-shrink: 0;
        padding: 1.1rem;
        border-left: 1px solid #e9ecef;
        background: #f8f9fa;
        overflow-y: auto;
    }

    .side-panel label {
        font-size: .78rem;
        font-weight: 600;
        color: var(--cv-primary-dark);
    }
</style>

<!-- Cabecera -->
<div class="cv-section-header">
    <div>
        <h4><i class="fas fa-file-pdf me-2"></i><?php echo $T['header_title']; ?>
            <span class="badge bg-white ms-2 fw-bold" style="color:var(--cv-primary);font-size:.8rem;" id="totalCVs">0</span>
        </h4>
        <small style="opacity:.8;"><?php echo $T['header_sub']; ?></small>
    </div>
    <button class="btn btn-light btn-sm" onclick="loadCVs()">
        <i class="fas fa-sync-alt me-1"></i><?php echo $T['refresh']; ?>
    </button>
</div>

<!-- Filtros -->
<div class="filtros-bar">
    <button class="filtro-btn active f-todos" onclick="filtrarCVs('')"> <?php echo $T['all']; ?></button>
    <button class="filtro-btn f-pendiente" onclick="filtrarCVs('pendiente')"> ⏳ <?php echo $T['pending']; ?></button>
    <button class="filtro-btn f-revisado" onclick="filtrarCVs('revisado')"> 👁 <?php echo $T['reviewed']; ?></button>
    <button class="filtro-btn f-entrevista" onclick="filtrarCVs('entrevista')">📅 <?php echo $T['interview']; ?></button>
    <button class="filtro-btn f-rechazado" onclick="filtrarCVs('rechazado')"> ❌ <?php echo $T['rejected']; ?></button>
    <button class="filtro-btn f-contratado" onclick="filtrarCVs('contratado')">✅ <?php echo $T['hired']; ?></button>
</div>

<!-- Lista -->
<div id="cvsList">
    <div class="cv-empty">
        <i class="fas fa-spinner fa-spin"></i>
        <p><?php echo $T['loading']; ?></p>
    </div>
</div>

<!-- Modal Ver CV -->
<div class="modal fade" id="modalVerCV" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title text-white fw-bold mb-0" id="mCVNombre">CV</h5>
                    <small class="text-white" style="opacity:.75;" id="mCVCargo"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 d-flex">
                <div class="flex-grow-1">
                    <iframe id="cvIframe" title="CV"></iframe>
                </div>
                <div class="side-panel">
                    <h6 class="fw-bold mb-3" style="color:var(--cv-primary-dark);">
                        <i class="fas fa-cog me-1"></i><?php echo $T['management']; ?>
                    </h6>
                    <div id="mCVInfo" class="mb-3" style="font-size:.76rem;color:#495057;line-height:1.9;"></div>

                    <label class="mb-1 d-block"><?php echo $T['status_label']; ?></label>
                    <select class="form-select form-select-sm mb-2" id="cvEstadoSel">
                        <option value="pendiente">⏳ <?php echo $T['pending']; ?></option>
                        <option value="revisado">👁 <?php echo $T['reviewed']; ?></option>
                        <option value="entrevista">📅 <?php echo $T['interview']; ?></option>
                        <option value="rechazado">❌ <?php echo $T['rejected']; ?></option>
                        <option value="contratado">✅ <?php echo $T['hired']; ?></option>
                    </select>

                    <label class="mb-1 d-block"><?php echo $T['internal_notes']; ?></label>
                    <textarea id="cvNotasTxt" class="form-control form-control-sm mb-3"
                        rows="4" placeholder="<?php echo $T['notes_ph']; ?>"></textarea>

                    <div class="d-grid gap-2">
                        <button class="btn btn-sm btn-primary" onclick="guardarEstado()">
                            <i class="fas fa-save me-1"></i><?php echo $T['save_status']; ?>
                        </button>
                        <a id="cvDownloadBtn" href="#" target="_blank" class="btn btn-sm btn-outline-success">
                            <i class="fas fa-download me-1"></i><?php echo $T['download_pdf']; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        'use strict';

        const CV_API = <?php echo json_encode($apiUrl); ?>;
        const TXT_LOADING = <?php echo json_encode($T['loading_short']); ?>;
        const TXT_NOAPP = <?php echo json_encode($T['no_apps']); ?>;
        const TXT_NOFILTER = <?php echo json_encode($T['no_apps_filter']); ?>;
        const TXT_VIEWCV = <?php echo json_encode($T['view_cv']); ?>;
        const TXT_DELETE = <?php echo json_encode($T['delete']); ?>;
        const TXT_CONFIRM = <?php echo json_encode($T['confirm_delete']); ?>;
        const TXT_SAVED = <?php echo json_encode($T['saved']); ?>;
        const TXT_SAVE = <?php echo json_encode($T['save_status']); ?>;
        const TXT_ERROR = <?php echo json_encode($T['error']); ?>;
        const BASE_URL = <?php echo json_encode($base); ?>;

        let todosLosCVs = [];
        let filtroActual = '';
        let cvActualId = null;

        window.loadCVs = async function(estado = '') {
            const list = document.getElementById('cvsList');
            list.innerHTML = `<div class="cv-empty"><i class="fas fa-spinner fa-spin"></i><p>${TXT_LOADING}</p></div>`;
            try {
                const url = CV_API + '?action=listar' + (estado ? '&estado=' + estado : '');
                const data = JSON.parse(await (await fetch(url)).text());
                if (!data.success) throw new Error(data.error);

                todosLosCVs = data.data.solicitudes;
                document.getElementById('totalCVs').textContent = todosLosCVs.length;
                const badge = document.getElementById('cvsBadgeMenu');
                if (badge) badge.textContent = todosLosCVs.length;
                renderCVs(todosLosCVs);
            } catch (e) {
                list.innerHTML = `<div class="cv-empty"><i class="fas fa-exclamation-triangle text-danger"></i><p>${TXT_ERROR}: ${e.message}</p></div>`;
            }
        };

        window.filtrarCVs = function(estado) {
            filtroActual = estado;
            document.querySelectorAll('.filtro-btn').forEach(b => b.classList.remove('active'));
            document.querySelector('.' + (estado ? 'f-' + estado : 'f-todos'))?.classList.add('active');
            renderCVs(estado ? todosLosCVs.filter(c => c.estado === estado) : todosLosCVs);
        };

        function renderCVs(list) {
            const el = document.getElementById('cvsList');
            if (!list.length) {
                el.innerHTML = `<div class="cv-empty"><i class="fas fa-inbox"></i><p>${filtroActual ? TXT_NOFILTER : TXT_NOAPP}</p></div>`;
                return;
            }
            const icons = {
                pendiente: '⏳',
                revisado: '👁',
                entrevista: '📅',
                rechazado: '❌',
                contratado: '✅'
            };
            el.innerHTML = list.map(cv => {
                const ini = ((cv.nombre || '')[0] || '') + ((cv.apellido || '')[0] || '');
                const kb = cv.cv_size ? Math.round(cv.cv_size / 1024) + ' KB' : '';
                return `
            <div class="cv-card" id="cvCard-${cv.id}">
                <div class="cv-avatar">${esc(ini).toUpperCase()}</div>
                <div class="cv-info">
                    <div class="cv-name">${esc(cv.nombre)} ${esc(cv.apellido)}</div>
                    <div class="cv-cargo"><i class="fas fa-briefcase me-1"></i>${esc(cv.cargo_aplica)}</div>
                    <div class="cv-meta">
                        <span><i class="fas fa-envelope"></i>${esc(cv.email)}</span>
                        <span><i class="fas fa-phone"></i>${esc(cv.telefono)}</span>
                        <span><i class="fas fa-calendar"></i>${cv.fecha}</span>
                        ${kb ? `<span><i class="fas fa-file-pdf" style="color:#dc2626;"></i>${kb}</span>` : ''}
                    </div>
                </div>
                <div class="cv-actions">
                    <span class="cv-estado ${cv.estado}">${icons[cv.estado]||''} ${cv.estado}</span>
                    <button class="cv-btn cv-btn-ver" onclick="verCV(${cv.id})">
                        <i class="fas fa-eye"></i> ${TXT_VIEWCV}
                    </button>
                    <button class="cv-btn cv-btn-del" onclick="eliminarCV(${cv.id})">
                        <i class="fas fa-trash"></i> ${TXT_DELETE}
                    </button>
                </div>
            </div>`;
            }).join('');
        }

        window.verCV = function(id) {
            const cv = todosLosCVs.find(c => c.id == id);
            if (!cv) return;
            cvActualId = id;
            document.getElementById('mCVNombre').textContent = cv.nombre + ' ' + cv.apellido;
            document.getElementById('mCVCargo').textContent = cv.cargo_aplica;
            document.getElementById('cvEstadoSel').value = cv.estado;
            document.getElementById('cvNotasTxt').value = cv.notas || '';
            document.getElementById('mCVInfo').innerHTML =
                '<strong>📧</strong> ' + esc(cv.email) + '<br>' +
                '<strong>📞</strong> ' + esc(cv.telefono) + '<br>' +
                '<strong>📅</strong> ' + cv.fecha + '<br>' +
                '<strong>📄</strong> ' + esc(cv.cv_filename);
            const pdfUrl = BASE_URL + '/public/' + cv.cv_path;
            document.getElementById('cvIframe').src = pdfUrl;
            document.getElementById('cvDownloadBtn').href = pdfUrl;
            new bootstrap.Modal(document.getElementById('modalVerCV')).show();
        };

        window.guardarEstado = async function() {
            if (!cvActualId) return;
            const estado = document.getElementById('cvEstadoSel').value;
            const notas = document.getElementById('cvNotasTxt').value.trim();
            const btn = document.querySelector('#modalVerCV .btn-primary');
            try {
                const data = JSON.parse(await (await fetch(CV_API, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'cambiar_estado',
                        id: cvActualId,
                        estado,
                        notas
                    })
                })).text());
                if (!data.success) throw new Error(data.error);
                const idx = todosLosCVs.findIndex(c => c.id == cvActualId);
                if (idx > -1) {
                    todosLosCVs[idx].estado = estado;
                    todosLosCVs[idx].notas = notas;
                }
                filtrarCVs(filtroActual);
                if (btn) {
                    btn.innerHTML = `<i class="fas fa-check me-1"></i>${TXT_SAVED}`;
                    btn.style.background = '#059669';
                    setTimeout(() => {
                        btn.innerHTML = `<i class="fas fa-save me-1"></i>${TXT_SAVE}`;
                        btn.style.background = '';
                    }, 1800);
                }
            } catch (e) {
                alert(TXT_ERROR + ': ' + e.message);
            }
        };

        window.eliminarCV = async function(id) {
            const cv = todosLosCVs.find(c => c.id == id);
            if (!cv) return;
            if (!confirm(TXT_CONFIRM.replace('%s', cv.nombre).replace('%s', cv.apellido))) return;
            try {
                const data = JSON.parse(await (await fetch(CV_API, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'eliminar',
                        id
                    })
                })).text());
                if (!data.success) throw new Error(data.error);
                todosLosCVs = todosLosCVs.filter(c => c.id != id);
                document.getElementById('totalCVs').textContent = todosLosCVs.length;
                const badge = document.getElementById('cvsBadgeMenu');
                if (badge) badge.textContent = todosLosCVs.length;
                filtrarCVs(filtroActual);
            } catch (e) {
                alert(TXT_ERROR + ': ' + e.message);
            }
        };

        function esc(str) {
            return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        document.addEventListener('DOMContentLoaded', () => loadCVs());
    })();
</script>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>