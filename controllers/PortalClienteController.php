<?php
require_once __DIR__ . '/../models/Orden.php';

class PortalClienteController {
    private Orden $ordenModel;

    public function __construct(PDO $pdo) {
        $this->ordenModel = new Orden($pdo);
    }

    public function dashboard(): void {
        AuthMiddleware::requireRole(['cliente']);
        $usuarioId = (int) $_SESSION['user']['id'];
        $vehiculos = $this->ordenModel->listarVehiculosPorClienteUsuario($usuarioId);
        $ordenes   = $this->ordenModel->listarPorClienteUsuario($usuarioId);
        $titulo    = 'Mis Vehículos y Órdenes';
        require __DIR__ . '/../views/cliente/dashboard.php';
    }

    private function autorizarOrdenPropia(int $ordenId): array {
        AuthMiddleware::requireRole(['cliente']);
        $orden = $this->ordenModel->obtenerDetalleCompleto($ordenId);
        if (!$orden) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            exit;
        }
        if ((int) $orden['cliente_usuario_id'] !== (int) $_SESSION['user']['id']) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            exit;
        }
        return $orden;
    }

    public function verOrden(int $ordenId): void {
        $orden  = $this->autorizarOrdenPropia($ordenId);
        $titulo = 'Seguimiento ' . $orden['folio'];
        require __DIR__ . '/../views/cliente/orden.php';
    }

    public function aprobarPresupuesto(int $ordenId): void {
        $this->autorizarOrdenPropia($ordenId);
        verify_csrf();

        $res = $this->ordenModel->registrarDecisionCliente($ordenId, (int) $_SESSION['user']['id'], 'aprobado');
        set_flash(
            $res['ok'] ? 'success' : 'error',
            $res['ok'] ? 'Presupuesto aprobado. El taller iniciará la reparación de tu vehículo.' : $res['error']
        );
        redirect("/cliente/ordenes/{$ordenId}");
    }

    public function rechazarPresupuesto(int $ordenId): void {
        $this->autorizarOrdenPropia($ordenId);
        verify_csrf();

        $motivo = $_POST['motivo_rechazo'] ?? '';
        $res = $this->ordenModel->registrarDecisionCliente($ordenId, (int) $_SESSION['user']['id'], 'rechazado', $motivo);
        set_flash(
            $res['ok'] ? 'success' : 'error',
            $res['ok'] ? 'Presupuesto rechazado. La orden quedó pausada hasta recibir un ajuste.' : $res['error']
        );
        redirect("/cliente/ordenes/{$ordenId}");
    }

    public function historialVehiculo(int $vehiculoId): void {
        AuthMiddleware::requireRole(['cliente']);
        $vehiculo = $this->ordenModel->obtenerVehiculoConDueno($vehiculoId);
        if (!$vehiculo) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            exit;
        }
        if ((int) $vehiculo['usuario_id'] !== (int) $_SESSION['user']['id']) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            exit;
        }

        $fechaInicio = $_GET['fecha_inicio'] ?? '';
        $fechaFin    = $_GET['fecha_fin'] ?? '';
        $ordenes     = $this->ordenModel->historialPorVehiculo($vehiculoId, $fechaInicio ?: null, $fechaFin ?: null);
        $titulo      = 'Historial · ' . $vehiculo['placa'];
        $urlBase     = "/cliente/vehiculos/{$vehiculoId}/historial";
        $urlVolver   = '/cliente';
        require __DIR__ . '/../views/ordenes/historial.php';
    }
}