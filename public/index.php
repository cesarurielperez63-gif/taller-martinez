<?php
declare(strict_types=1);

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../controllers/AuthController.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';

$authController = new AuthController($pdo);

match (true) {
    $path === '/' && $method === 'GET' => empty($_SESSION['user'])
        ? redirect('/login')
        : redirect(home_by_role($_SESSION['user']['rol'])),

    $path === '/login'  && $method === 'GET'  => $authController->showLogin(),
    $path === '/login'  && $method === 'POST' => $authController->login(),
    $path === '/logout' && $method === 'POST' => $authController->logout(),

    $path === '/admin' && $method === 'GET' => (function () {
        AuthMiddleware::requireRole(['admin']);
        require __DIR__ . '/../views/admin/dashboard.php';
    })(),

    $path === '/mecanico' && $method === 'GET' => (function () {
        AuthMiddleware::requireRole(['mecanico']);
        require __DIR__ . '/../views/mecanico/dashboard.php';
    })(),

    $path === '/cliente' && $method === 'GET' => (function () {
        AuthMiddleware::requireRole(['cliente']);
        require __DIR__ . '/../views/cliente/dashboard.php';
    })(),

    default => (function () {
        http_response_code(404);
        require __DIR__ . '/../views/errors/404.php';
    })(),
};