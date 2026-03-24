<?php
/**
 * MILAGRO DE VIDA COMMUNITY SERVICES, LLC
 * Controlador de Autenticación
 */

require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/models/UserModel.php';

class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = $this->loadModel('UserModel');
    }
    
    /**
     * Mostrar formulario de login
     */
    public function login() {
        // Si ya está autenticado, redirigir al dashboard
        if (isset($_SESSION['user_id'])) {
            $this->redirect(APP_URL . '/public/index.php?controller=dashboard&action=index');
        }
        
        $data = [
            'title' => 'Iniciar Sesión',
            'error' => $_SESSION['login_error'] ?? null
        ];
        
        unset($_SESSION['login_error']);
        
        $this->loadView('auth/login', $data);
    }
    
    /**
     * Procesar login
     */
    public function doLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/public/index.php?controller=auth&action=login');
        }
        
        $username = $this->sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            $_SESSION['login_error'] = 'Por favor ingrese usuario y contraseña';
            $this->redirect(APP_URL . '/public/index.php?controller=auth&action=login');
        }
        
        $user = $this->userModel->authenticate($username, $password);
        
        if ($user) {
            // Establecer sesión
            $_SESSION['user_id'] = $user['id_usuario'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['rol'];
            $_SESSION['user_name'] = $user['nombre_completo'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['login_time'] = time();
            
            // Registrar en auditoría
            $this->logAction('LOGIN', null, null, "Usuario {$username} inició sesión");
            
            // Redirigir al dashboard
            $this->redirect(APP_URL . '/public/index.php?controller=dashboard&action=index');
        } else {
            $_SESSION['login_error'] = 'Usuario o contraseña incorrectos';
            $this->redirect(APP_URL . '/public/index.php?controller=auth&action=login');
        }
    }
    
    /**
     * Cerrar sesión
     */
    public function logout() {
        // Registrar en auditoría
        if (isset($_SESSION['username'])) {
            $this->logAction('LOGOUT', null, null, "Usuario {$_SESSION['username']} cerró sesión");
        }
        
        // Destruir sesión
        session_destroy();
        
        $this->redirect(APP_URL . '/public/index.php?controller=auth&action=login');
    }
    
    /**
     * Verificar sesión (para AJAX)
     */
    public function checkSession() {
        $active = isset($_SESSION['user_id']);
        $this->jsonResponse(['active' => $active]);
    }
}
?>
