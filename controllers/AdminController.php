<?php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Catalogo.php';
require_once __DIR__ . '/../models/Orden.php';

class AdminController {
    private Usuario $usuarioModel;
    private Catalogo $catalogoModel;
    private Orden $ordenModel;

    public function __construct(PDO $pdo) {
        $this->usuarioModel  = new Usuario($pdo);
        $this->catalogoModel = new Catalogo($pdo);
        $this->ordenModel    = new Orden($pdo);
    }

    public function dashboard(): void {
        AuthMiddleware::requireRole(['admin']);
        $titulo = 'Dashboard Administrador';
        $metricas = $this->ordenModel->obtenerMetricasDashboard();
        require __DIR__ . '/../views/admin/dashboard.php';
    }

    public function historialVehiculo(int $vehiculoId): void {
        AuthMiddleware::requireRole(['admin']);
        $vehiculo = $this->ordenModel->obtenerVehiculoConDueno($vehiculoId);
        if (!$vehiculo) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            exit;
        }

        $fechaInicio = $_GET['fecha_inicio'] ?? '';
        $fechaFin    = $_GET['fecha_fin'] ?? '';
        $ordenes     = $this->ordenModel->historialPorVehiculo($vehiculoId, $fechaInicio ?: null, $fechaFin ?: null);
        $titulo      = 'Historial · ' . $vehiculo['placa'];
        $urlBase     = "/admin/vehiculos/{$vehiculoId}/historial";
        $urlVolver   = '/admin/clientes';
        require __DIR__ . '/../views/ordenes/historial.php';
    }

    public function mecanicos(): void {
        AuthMiddleware::requireRole(['admin']);
        $titulo = 'Mecánicos';
        $mecanicos = $this->usuarioModel->listarMecanicos();
        require __DIR__ . '/../views/admin/mecanicos.php';
    }

    public function crearMecanico(): void {
        AuthMiddleware::requireRole(['admin']);
        verify_csrf();

        $res = $this->usuarioModel->crearMecanico(
            $_POST['nombre'] ?? '',
            $_POST['email'] ?? '',
            $_POST['password'] ?? ''
        );

        set_flash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Mecánico creado correctamente.' : $res['error']);
        redirect('/admin/mecanicos');
    }

    public function toggleMecanico(): void {
        AuthMiddleware::requireRole(['admin']);
        verify_csrf();

        $id = (int) ($_POST['id'] ?? 0);
        $this->usuarioModel->toggleMecanico($id);
        set_flash('success', 'Estado del mecánico actualizado.');
        redirect('/admin/mecanicos');
    }

    public function catalogo(): void {
        AuthMiddleware::requireRole(['admin']);
        $titulo = 'Catálogo de Servicios y Refacciones';
        $items = $this->catalogoModel->listarTodos();
        require __DIR__ . '/../views/admin/catalogo.php';
    }

    public function crearCatalogo(): void {
        AuthMiddleware::requireRole(['admin']);
        verify_csrf();

        $res = $this->catalogoModel->crear(
            $_POST['tipo'] ?? '',
            $_POST['nombre'] ?? '',
            (float) ($_POST['precio_unitario'] ?? 0)
        );

        set_flash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Concepto agregado al catálogo.' : $res['error']);
        redirect('/admin/catalogo');
    }

    public function editarCatalogo(): void {
        AuthMiddleware::requireRole(['admin']);
        verify_csrf();

        $res = $this->catalogoModel->actualizarPrecio(
            (int) ($_POST['id'] ?? 0),
            $_POST['nombre'] ?? '',
            (float) ($_POST['precio_unitario'] ?? 0)
        );

        set_flash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Concepto actualizado.' : $res['error']);
        redirect('/admin/catalogo');
    }

    public function toggleCatalogo(): void {
        AuthMiddleware::requireRole(['admin']);
        verify_csrf();

        $this->catalogoModel->toggleActivo((int) ($_POST['id'] ?? 0));
        set_flash('success', 'Estado del concepto actualizado.');
        redirect('/admin/catalogo');
    }
}