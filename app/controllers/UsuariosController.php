<?php

/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Controlador de Usuarios del Sistema
 * Solo accesible por ROLE_ADMIN
 */

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/UserModel.php';

class UsuariosController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->checkPermission([ROLE_ADMIN]);
        $this->userModel = $this->loadModel('UserModel');
    }

    /**
     * Listado de usuarios
     */
    public function index()
    {
        $usuarios = $this->userModel->getAll();

        $data = [
            'title'    => 'Gestión de Usuarios',
            'usuarios' => $usuarios,
        ];

        $this->loadView('usuarios/index', $data);
    }

    /**
     * Formulario: nuevo usuario
     */
    public function crear()
    {
        $data = [
            'title'   => 'Nuevo Usuario',
            'usuario' => null,
            'errores' => [],
        ];

        $this->loadView('usuarios/form', $data);
    }

    /**
     * Guardar nuevo usuario
     */
    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/public/index.php?controller=usuarios&action=index');
        }

        $errores = $this->validatePost(['username', 'email', 'nombre_completo', 'rol', 'password']);

        if (empty($errores)) {
            if (strlen($_POST['password']) < 8) {
                $errores[] = 'La contraseña debe tener al menos 8 caracteres';
            }
            if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'El correo electrónico no es válido';
            }
            if (!in_array($_POST['rol'], ['administrador', 'gestor', 'consulta'])) {
                $errores[] = 'El rol seleccionado no es válido';
            }
            if ($this->userModel->usernameExists($this->sanitize($_POST['username']))) {
                $errores[] = 'El nombre de usuario ya existe';
            }
        }

        if (!empty($errores)) {
            $this->loadView('usuarios/form', [
                'title'   => 'Nuevo Usuario',
                'usuario' => $_POST,
                'errores' => $errores,
            ]);
            return;
        }

        $data = [
            'username'        => $this->sanitize($_POST['username']),
            'email'           => $this->sanitize($_POST['email']),
            'nombre_completo' => $this->sanitize($_POST['nombre_completo']),
            'rol'             => $this->sanitize($_POST['rol']),
            'password'        => $_POST['password'],
            'activo'          => isset($_POST['activo']) ? 1 : 0,
            'id_terapeuta'    => !empty($_POST['id_terapeuta']) ? (int)$_POST['id_terapeuta'] : null,
        ];

        $this->userModel->create($data);

        $this->logAction(
            'CREATE',
            'usuarios_sistema',
            null,
            "Usuario creado: {$data['username']} con rol {$data['rol']}"
        );

        $_SESSION['flash_success'] = 'Usuario creado correctamente';
        $this->redirect(APP_URL . '/public/index.php?controller=usuarios&action=index');
    }

    /**
     * Formulario: editar usuario
     */
    public function editar()
    {
        $id      = (int)($_GET['id'] ?? 0);
        $usuario = $this->userModel->getById($id);

        if (!$usuario) {
            $_SESSION['flash_error'] = 'Usuario no encontrado';
            $this->redirect(APP_URL . '/public/index.php?controller=usuarios&action=index');
        }

        $data = [
            'title'   => 'Editar Usuario',
            'usuario' => $usuario,
            'errores' => [],
        ];

        $this->loadView('usuarios/form', $data);
    }

    /**
     * Guardar edición de usuario
     */
    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/public/index.php?controller=usuarios&action=index');
        }

        $id      = (int)($_POST['id'] ?? 0);
        $errores = $this->validatePost(['username', 'email', 'nombre_completo', 'rol']);

        if (empty($errores)) {
            if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'El correo electrónico no es válido';
            }
            if (!in_array($_POST['rol'], ['administrador', 'gestor', 'consulta'])) {
                $errores[] = 'El rol seleccionado no es válido';
            }
            if ($this->userModel->usernameExists($this->sanitize($_POST['username']), $id)) {
                $errores[] = 'El nombre de usuario ya está en uso';
            }
            if (!empty($_POST['password']) && strlen($_POST['password']) < 8) {
                $errores[] = 'La nueva contraseña debe tener al menos 8 caracteres';
            }
        }

        if (!empty($errores)) {
            $usuario = $this->userModel->getById($id);
            $usuario = array_merge($usuario, $_POST);
            $this->loadView('usuarios/form', [
                'title'   => 'Editar Usuario',
                'usuario' => $usuario,
                'errores' => $errores,
            ]);
            return;
        }

        $this->userModel->update($id, [
            'username'        => $this->sanitize($_POST['username']),
            'email'           => $this->sanitize($_POST['email']),
            'nombre_completo' => $this->sanitize($_POST['nombre_completo']),
            'rol'             => $this->sanitize($_POST['rol']),
            'activo'          => isset($_POST['activo']) ? 1 : 0,
            'id_terapeuta'    => !empty($_POST['id_terapeuta']) ? (int)$_POST['id_terapeuta'] : null,
        ]);

        // Cambiar contraseña solo si se proporcionó una nueva
        if (!empty($_POST['password'])) {
            $this->userModel->changePassword($id, $_POST['password']);
        }

        $this->logAction(
            'UPDATE',
            'usuarios_sistema',
            $id,
            "Usuario actualizado: " . $this->sanitize($_POST['username'])
        );

        $_SESSION['flash_success'] = 'Usuario actualizado correctamente';
        $this->redirect(APP_URL . '/public/index.php?controller=usuarios&action=index');
    }

    /**
     * Cambiar estado: activo / suspendido / revocado
     */
    public function cambiarEstado()
    {
        $id     = (int)($_GET['id']     ?? 0);
        $estado = (int)($_GET['estado'] ?? 1);

        // No puede modificarse a sí mismo
        if ($id === (int)$_SESSION['user_id']) {
            $this->jsonResponse(['success' => false, 'message' => 'No puedes modificar tu propia cuenta']);
        }

        if (!in_array($estado, [0, 1])) {
            $this->jsonResponse(['success' => false, 'message' => 'Estado no válido']);
        }

        $this->userModel->setActivo($id, $estado);

        $etiqueta = $estado === 1 ? 'activado' : 'suspendido';
        $this->logAction('UPDATE', 'usuarios_sistema', $id, "Usuario $etiqueta");

        $this->jsonResponse(['success' => true, 'message' => "Usuario $etiqueta correctamente"]);
    }

    /**
     * Eliminar usuario
     */
    public function eliminar()
    {
        $id = (int)($_GET['id'] ?? 0);

        if ($id === (int)$_SESSION['user_id']) {
            $this->jsonResponse(['success' => false, 'message' => 'No puedes eliminar tu propia cuenta']);
        }

        $usuario = $this->userModel->getById($id);
        if (!$usuario) {
            $this->jsonResponse(['success' => false, 'message' => 'Usuario no encontrado']);
        }

        $this->userModel->delete($id);

        $this->logAction(
            'DELETE',
            'usuarios_sistema',
            $id,
            "Usuario eliminado: {$usuario['username']}"
        );

        $this->jsonResponse(['success' => true, 'message' => 'Usuario eliminado correctamente']);
    }

    /**
     * Cambiar contraseña desde modal (AJAX)
     */
    public function cambiarPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Método no permitido']);
        }

        $id  = (int)($_POST['id']              ?? 0);
        $pwd = trim($_POST['nueva_password']   ?? '');
        $rep = trim($_POST['repetir_password'] ?? '');

        if (strlen($pwd) < 8) {
            $this->jsonResponse(['success' => false, 'message' => 'La contraseña debe tener al menos 8 caracteres']);
        }
        if ($pwd !== $rep) {
            $this->jsonResponse(['success' => false, 'message' => 'Las contraseñas no coinciden']);
        }

        $this->userModel->changePassword($id, $pwd);

        $this->logAction('UPDATE', 'usuarios_sistema', $id, 'Contraseña cambiada por administrador');

        $this->jsonResponse(['success' => true, 'message' => 'Contraseña actualizada correctamente']);
    }
}
