<?php

/**
 * BlogController.php
 * Controlador del Blog - Milagro de Vida
 * Ubicación: app/controllers/BlogController.php
 * Roles: ROLE_ADMIN y ROLE_GESTOR pueden publicar/editar
 *        ROLE_CONSULTA solo puede ver el listado
 */

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/BlogModel.php';

class BlogController extends Controller
{

    private BlogModel $blog;

    public function __construct()
    {
        $this->requireAuth();
        $this->blog = new BlogModel($this->getBlogConnection());
    }

    // ── Listado de posts (todos los roles) ───────────────────
    public function index(): void
    {
        $buscar = trim($_GET['q']   ?? '');
        $cat    = trim($_GET['cat'] ?? '');
        $estado = $_GET['estado']   ?? '';

        $posts      = $this->blog->getTodos($buscar, $cat, $estado);
        $categorias = $this->blog->getCategorias();
        $stats      = $this->blog->getStats();

        $data = [
            'title'      => 'Blog y Noticias',
            'posts'      => $posts,
            'categorias' => $categorias,
            'stats'      => $stats,
            'buscar'     => $buscar,
            'cat'        => $cat,
            'estado'     => $estado,
            'puede_editar' => $this->tienePermiso(),
        ];
        $this->loadView('blog/index', $data);
    }

    // ── Formulario nuevo post ─────────────────────────────────
    public function crear(): void
    {
        $this->requirePermiso();
        $categorias = $this->blog->getCategorias();
        $data = [
            'title'      => 'Nuevo Artículo',
            'post'       => null,
            'categorias' => $categorias,
            'errores'    => [],
        ];
        $this->loadView('blog/form', $data);
    }

    // ── Guardar nuevo post ────────────────────────────────────
    public function guardar(): void
    {
        $this->requirePermiso();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectBlog('blog', 'index');
            return;
        }

        $d = $this->sanitizarPost();
        $errores = $this->validar($d);

        if ($errores) {
            $data = [
                'title'      => 'Nuevo Artículo',
                'post'       => $d,
                'categorias' => $this->blog->getCategorias(),
                'errores'    => $errores,
            ];
            $this->loadView('blog/form', $data);
            return;
        }

        $d['autor_id']     = $_SESSION['user_id'] ?? $_SESSION['usuario_id'] ?? null;
        $d['autor_nombre'] = $_SESSION['nombre']   ?? $_SESSION['username']   ?? 'Equipo MDV';

        $id = $this->blog->crear($d);
        $_SESSION['flash_ok'] = 'Artículo publicado correctamente.';
        $this->redirectBlog('blog', 'index');
    }

    // ── Formulario editar post ────────────────────────────────
    public function editar(): void
    {
        $this->requirePermiso();
        $id   = (int)($_GET['id'] ?? 0);
        $post = $this->blog->getById($id);

        if (!$post) {
            $_SESSION['flash_error'] = 'Artículo no encontrado.';
            $this->redirectBlog('blog', 'index');
            return;
        }

        $data = [
            'title'      => 'Editar Artículo',
            'post'       => $post,
            'categorias' => $this->blog->getCategorias(),
            'errores'    => [],
        ];
        $this->loadView('blog/form', $data);
    }

    // ── Guardar edición ───────────────────────────────────────
    public function actualizar(): void
    {
        $this->requirePermiso();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectBlog('blog', 'index');
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $d  = $this->sanitizarPost();
        $errores = $this->validar($d);

        if ($errores) {
            $d['id'] = $id;
            $data = [
                'title'      => 'Editar Artículo',
                'post'       => $d,
                'categorias' => $this->blog->getCategorias(),
                'errores'    => $errores,
            ];
            $this->loadView('blog/form', $data);
            return;
        }

        $this->blog->actualizar($id, $d);
        $_SESSION['flash_ok'] = 'Artículo actualizado correctamente.';
        $this->redirectBlog('blog', 'index');
    }

    // ── Eliminar post ─────────────────────────────────────────
    public function eliminar(): void
    {
        $this->requirePermiso();
        $id = (int)($_GET['id'] ?? 0);
        if ($id) {
            $this->blog->eliminar($id);
            $_SESSION['flash_ok'] = 'Artículo eliminado.';
        }
        $this->redirectBlog('blog', 'index');
    }

    // ── Toggle publicado/borrador ─────────────────────────────
    public function togglePublicado(): void
    {
        $this->requirePermiso();
        $id = (int)($_GET['id'] ?? 0);
        if ($id) $this->blog->togglePublicado($id);
        $this->redirectBlog('blog', 'index');
    }

    // ── Ver artículo completo (página pública desde dashboard) ─
    public function ver(): void
    {
        $id   = (int)($_GET['id'] ?? 0);
        $post = $this->blog->getById($id);
        if (!$post) {
            $_SESSION['flash_error'] = 'Artículo no encontrado.';
            $this->redirectBlog('blog', 'index');
            return;
        }
        $data = ['title' => $post['titulo_es'], 'post' => $post];
        $this->loadView('blog/ver', $data);
    }

    // ── Helpers privados ──────────────────────────────────────
    private function sanitizarPost(): array
    {
        return [
            'titulo_es'    => trim(strip_tags($_POST['titulo_es']    ?? '')),
            'titulo_en'    => trim(strip_tags($_POST['titulo_en']    ?? '')),
            'excerpt_es'   => trim(strip_tags($_POST['excerpt_es']   ?? '')),
            'excerpt_en'   => trim(strip_tags($_POST['excerpt_en']   ?? '')),
            'contenido_es' => trim($_POST['contenido_es'] ?? ''),  // Permite HTML
            'contenido_en' => trim($_POST['contenido_en'] ?? ''),
            'categoria'    => trim(strip_tags($_POST['categoria']    ?? 'General')),
            'imagen_url'   => trim(strip_tags($_POST['imagen_url']   ?? '')),
            'slug'         => trim(strip_tags($_POST['slug']         ?? '')),
            'publicado'    => isset($_POST['publicado'])  ? 1 : 0,
            'destacado'    => isset($_POST['destacado'])  ? 1 : 0,
            'fecha_pub'    => trim($_POST['fecha_pub']   ?? date('Y-m-d')),
        ];
    }

    private function validar(array $d): array
    {
        $err = [];
        if (!$d['titulo_es'])    $err[] = 'El título en español es obligatorio.';
        if (!$d['excerpt_es'])   $err[] = 'El resumen en español es obligatorio.';
        if (!$d['contenido_es']) $err[] = 'El contenido en español es obligatorio.';
        if (!$d['categoria'])    $err[] = 'La categoría es obligatoria.';
        return $err;
    }

    private function tienePermiso(): bool
    {
        $rol = $_SESSION['user_role'] ?? '';
        return in_array($rol, [ROLE_ADMIN, ROLE_GESTOR], true);
    }

    private function requirePermiso(): void
    {
        if (!$this->tienePermiso()) {
            $_SESSION['flash_error'] = 'No tienes permisos para realizar esta acción.';
            $this->redirectBlog('blog', 'index');
            exit;
        }
    }

    // ── Ver artículo desde el landing público (por slug o id) ─
    public function ver_publico(): void
    {
        $slug = trim($_GET['slug'] ?? '');
        $id   = (int)($_GET['id']   ?? 0);
        $lang = in_array($_GET['lang'] ?? 'es', ['es', 'en']) ? ($_GET['lang'] ?? 'es') : 'es';

        $post = null;
        if ($slug) {
            $post = $this->blog->getBySlug($slug);
        } elseif ($id) {
            $post = $this->blog->getById($id);
        }

        if (!$post) {
            // Si no está autenticado, redirigir al landing
            if (!isset($_SESSION['user_id'])) {
                header('Location: landing.php');
                exit;
            }
            $_SESSION['flash_error'] = 'Artículo no encontrado.';
            $this->redirectBlog('blog', 'index');
            return;
        }

        // Elegir idioma
        $post['titulo_actual']   = $lang === 'en' && $post['titulo_en']    ? $post['titulo_en']    : $post['titulo_es'];
        $post['excerpt_actual']  = $lang === 'en' && $post['excerpt_en']   ? $post['excerpt_en']   : $post['excerpt_es'];
        $post['contenido_actual'] = $lang === 'en' && $post['contenido_en'] ? $post['contenido_en'] : $post['contenido_es'];
        $post['lang']            = $lang;

        $data = [
            'title' => $post['titulo_actual'],
            'post'  => $post,
            'lang'  => $lang,
        ];
        $this->loadView('blog/ver', $data);
    }

    // ── Helpers privados ──────────────────────────────────────

    // Redirect interno del blog (2 parámetros) — nombre distinto para no
    // colisionar con redirect() de la clase padre (que recibe URL completa)
    private function redirectBlog(string $controller, string $action): void
    {
        header("Location: index.php?controller={$controller}&action={$action}");
        exit;
    }

    private function getBlogConnection(): PDO
    {
        // Usa Database singleton del framework si está disponible
        if (class_exists('Database')) {
            return Database::getInstance()->getConnection();
        }
        // Fallback directo
        static $pdo = null;
        if (!$pdo) {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        }
        return $pdo;
    }
}
