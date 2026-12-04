<?php
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    private Usuario $usuarioModel;

    public function __construct(PDO $pdo) {
        $this->usuarioModel = new Usuario($pdo);
    }

    public function showLogin(): void {
        AuthMiddleware::guestOnly();
        $titulo = 'Iniciar sesión';
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void {
        AuthMiddleware::guestOnly();
        verify_csrf();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            set_flash('error', 'Ingresa tu correo y contraseña.');
            redirect('/login');
        }

        $res = $this->usuarioModel->autenticar($email, $password);
        if (!$res['ok']) {
            set_flash('error', $res['error']);
            redirect('/login');
        }

        $_SESSION['user'] = $res['user'];
        set_flash('success', 'Bienvenido, ' . $res['user']['nombre']);
        redirect(home_by_role($res['user']['rol']));
    }

    public function logout(): void {
        verify_csrf();
        $_SESSION = [];
        session_destroy();
        redirect('/login');
    }
}