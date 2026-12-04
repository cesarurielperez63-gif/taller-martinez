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
require_once __DIR__ . '/../controllers/AdminController.php';
require_once __DIR__ . '/../controllers/ClienteController.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';

$authController    = new AuthController($pdo);
$adminController   = new AdminController($pdo);
$clienteController = new ClienteController($pdo);

match (true) {
    $path === '/' && $method === 'GET' => empty($_SESSION['user'])
        ? redirect('/login')
        : redirect(home_by_role($_SESSION['user']['rol'])),

    // Auth (HU1)
    $path === '/login'  && $method === 'GET'  => $authController->showLogin(),
    $path === '/login'  && $method === 'POST' => $authController->login(),
    $path === '/logout' && $method === 'POST' => $authController->logout(),

    // Panel y módulos Admin (HU1, HU2, HU5 base)
    $path === '/admin'                   && $method === 'GET'  => $adminController->dashboard(),
    $path === '/admin/mecanicos'         && $method === 'GET'  => $adminController->mecanicos(),
    $path === '/admin/mecanicos/crear'   && $method === 'POST' => $adminController->crearMecanico(),
    $path === '/admin/mecanicos/toggle'  && $method === 'POST' => $adminController->toggleMecanico(),
    $path === '/admin/catalogo'          && $method === 'GET'  => $adminController->catalogo(),
    $path === '/admin/catalogo/crear'    && $method === 'POST' => $adminController->crearCatalogo(),
    $path === '/admin/catalogo/editar'   && $method === 'POST' => $adminController->editarCatalogo(),
    $path === '/admin/catalogo/toggle'   && $method === 'POST' => $adminController->toggleCatalogo(),

    // Clientes y Vehículos (HU2)
    $path === '/admin/clientes'          && $method === 'GET'  => $clienteController->index(),
    $path === '/admin/clientes/crear'    && $method === 'POST' => $clienteController->crear(),
    $path === '/admin/vehiculos/crear'   && $method === 'POST' => $clienteController->agregarVehiculo(),

    // Paneles base Mecánico y Cliente (se completan en Bloques 3 y 4)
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