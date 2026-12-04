<?php
class AuthMiddleware {
    public static function requireLogin(): void {
        if (empty($_SESSION['user'])) {
            redirect('/login');
        }
    }

    public static function requireRole(array $roles): void {
        self::requireLogin();
        if (!in_array($_SESSION['user']['rol'], $roles, true)) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }

    public static function guestOnly(): void {
        if (!empty($_SESSION['user'])) {
            redirect(home_by_role($_SESSION['user']['rol']));
        }
    }
}