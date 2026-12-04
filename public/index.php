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
require_once __DIR__ . '/../controllers/OrdenController.php';
require_once __DIR__ . '/../controllers/PortalClienteController.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';

$authController          = new AuthController($pdo);
$adminController         = new AdminController($pdo);
$clienteController       = new ClienteController($pdo);
$ordenController         = new OrdenController($pdo);
$portalClienteController = new PortalClienteController($pdo);

match (true) {
    $path === '/' && $method === 'GET' => empty($_SESSION['user'])
        ? redirect('/login')
        : redirect(home_by_role($_SESSION['user']['rol'])),

    // Autenticación (HU1)
    $path === '/login'  && $method === 'GET'  => $authController->showLogin(),
    $path === '/login'  && $method === 'POST' => $authController->login(),
    $path === '/logout' && $method === 'POST' => $authController->logout(),

    // Panel Admin, Mecánicos, Catálogo y Dashboard (HU1, HU5, HU9)
    $path === '/admin'                  && $method === 'GET'  => $adminController->dashboard(),
    $path === '/admin/mecanicos'        && $method === 'GET'  => $adminController->mecanicos(),
    $path === '/admin/mecanicos/crear'  && $method === 'POST' => $adminController->crearMecanico(),
    $path === '/admin/mecanicos/toggle' && $method === 'POST' => $adminController->toggleMecanico(),
    $path === '/admin/catalogo'         && $method === 'GET'  => $adminController->catalogo(),
    $path === '/admin/catalogo/crear'   && $method === 'POST' => $adminController->crearCatalogo(),
    $path === '/admin/catalogo/editar'  && $method === 'POST' => $adminController->editarCatalogo(),
    $path === '/admin/catalogo/toggle'  && $method === 'POST' => $adminController->toggleCatalogo(),

    // Clientes, Vehículos e Historial Admin (HU2, HU8)
    $path === '/admin/clientes'         && $method === 'GET'  => $clienteController->index(),
    $path === '/admin/clientes/crear'   && $method === 'POST' => $clienteController->crear(),
    $path === '/admin/vehiculos/crear'  && $method === 'POST' => $clienteController->agregarVehiculo(),
    $method === 'GET' && preg_match('#^/admin/vehiculos/(\d+)/historial$#', $path, $m) === 1 => $adminController->historialVehiculo((int) $m[1]),

    // Órdenes de Servicio y Panel Mecánico (HU3, HU4, HU5)
    $path === '/admin/ordenes'          && $method === 'GET'  => $ordenController->indexAdmin(),
    $path === '/admin/ordenes/crear'    && $method === 'GET'  => $ordenController->showCrear(),
    $path === '/admin/ordenes/crear'    && $method === 'POST' => $ordenController->crear(),
    $path === '/mecanico'               && $method === 'GET'  => $ordenController->indexMecanico(),

    $method === 'GET'  && preg_match('#^/ordenes/(\d+)$#', $path, $m) === 1                   => $ordenController->detalle((int) $m[1]),
    $method === 'POST' && preg_match('#^/ordenes/(\d+)/diagnostico$#', $path, $m) === 1       => $ordenController->guardarDiagnostico((int) $m[1]),
    $method === 'POST' && preg_match('#^/ordenes/(\d+)/estado$#', $path, $m) === 1            => $ordenController->avanzarEstado((int) $m[1]),
    $method === 'POST' && preg_match('#^/ordenes/(\d+)/detalles/agregar$#', $path, $m) === 1  => $ordenController->agregarDetalle((int) $m[1]),
    $method === 'POST' && preg_match('#^/ordenes/(\d+)/detalles/eliminar$#', $path, $m) === 1 => $ordenController->eliminarDetalle((int) $m[1]),

    // Portal Cliente, Presupuestos e Historial Propio (HU6, HU7, HU8)
    $path === '/cliente' && $method === 'GET' => $portalClienteController->dashboard(),
    $method === 'GET'  && preg_match('#^/cliente/ordenes/(\d+)$#', $path, $m) === 1             => $portalClienteController->verOrden((int) $m[1]),
    $method === 'POST' && preg_match('#^/cliente/ordenes/(\d+)/aprobar$#', $path, $m) === 1     => $portalClienteController->aprobarPresupuesto((int) $m[1]),
    $method === 'POST' && preg_match('#^/cliente/ordenes/(\d+)/rechazar$#', $path, $m) === 1    => $portalClienteController->rechazarPresupuesto((int) $m[1]),
    $method === 'GET'  && preg_match('#^/cliente/vehiculos/(\d+)/historial$#', $path, $m) === 1 => $portalClienteController->historialVehiculo((int) $m[1]),

    default => (function () {
        http_response_code(404);
        require __DIR__ . '/../views/errors/404.php';
    })(),
};