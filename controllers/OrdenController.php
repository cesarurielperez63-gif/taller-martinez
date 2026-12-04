<?php
require_once __DIR__ . '/../models/Orden.php';
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Catalogo.php';

class OrdenController {
    private Orden $ordenModel;
    private Cliente $clienteModel;
    private Usuario $usuarioModel;
    private Catalogo $catalogoModel;

    public function __construct(PDO $pdo) {
        $this->ordenModel    = new Orden($pdo);
        $this->clienteModel  = new Cliente($pdo);
        $this->usuarioModel  = new Usuario($pdo);
        $this->catalogoModel = new Catalogo($pdo);
    }

    // Listado completo para Administrador
    public function indexAdmin(): void {
        AuthMiddleware::requireRole(['admin']);
        $estadoFiltro = $_GET['estado'] ?? '';
        $ordenes = $this->ordenModel->listarTodas($estadoFiltro ?: null);
        $titulo = 'Órdenes de Servicio';
        require __DIR__ . '/../views/ordenes/index.php';
    }

    // Panel del Mecánico (solo SUS órdenes - HU4)
    public function indexMecanico(): void {
        AuthMiddleware::requireRole(['mecanico']);
        $ordenes = $this->ordenModel->listarPorMecanico($_SESSION['user']['id']);
        $titulo = 'Mis Órdenes Asignadas';
        require __DIR__ . '/../views/mecanico/dashboard.php';
    }

    // Formulario de creación (solo Admin - HU3)
    public function showCrear(): void {
        AuthMiddleware::requireRole(['admin']);
        $vehiculos = $this->clienteModel->listarTodosVehiculos();
        $mecanicos = $this->usuarioModel->listarMecanicosActivos();
        $titulo = 'Nueva Orden de Servicio';
        require __DIR__ . '/../views/ordenes/crear.php';
    }

    public function crear(): void {
        AuthMiddleware::requireRole(['admin']);
        verify_csrf();

        $res = $this->ordenModel->crear($_POST, $_FILES['fotos'] ?? null, $_SESSION['user']['id']);
        if (!$res['ok']) {
            set_flash('error', $res['error']);
            redirect('/admin/ordenes/crear');
        }

        set_flash('success', "Orden {$res['folio']} creada correctamente.");
        redirect('/ordenes/' . $res['id']);
    }

    // Verifica que el admin o el mecánico asignado tengan permiso sobre la orden
    private function autorizarAccesoOrden(int $ordenId): array {
        AuthMiddleware::requireRole(['admin', 'mecanico']);
        $orden = $this->ordenModel->obtenerDetalleCompleto($ordenId);
        if (!$orden) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            exit;
        }
        if ($_SESSION['user']['rol'] === 'mecanico' && (int) $orden['mecanico_id'] !== (int) $_SESSION['user']['id']) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            exit;
        }
        return $orden;
    }

    public function detalle(int $ordenId): void {
        $orden = $this->autorizarAccesoOrden($ordenId);
        $catalogo = $this->catalogoModel->listarActivos();
        $siguienteEstado = Orden::TRANSICIONES_TALLER[$orden['estado']] ?? null;
        $titulo = 'Orden ' . $orden['folio'];
        require __DIR__ . '/../views/ordenes/detalle.php';
    }

    public function guardarDiagnostico(int $ordenId): void {
        $this->autorizarAccesoOrden($ordenId);
        verify_csrf();

        $res = $this->ordenModel->guardarDiagnostico($ordenId, $_POST['diagnostico'] ?? '');
        set_flash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Diagnóstico guardado.' : $res['error']);
        redirect("/ordenes/{$ordenId}");
    }

    public function avanzarEstado(int $ordenId): void {
        $this->autorizarAccesoOrden($ordenId);
        verify_csrf();

        $nuevoEstado = $_POST['nuevo_estado'] ?? '';
        $nota = $_POST['nota'] ?? '';
        $res = $this->ordenModel->avanzarEstado($ordenId, $nuevoEstado, $_SESSION['user']['id'], $nota);
        set_flash($res['ok'] ? 'success' : 'error', $res['ok'] ? "Orden actualizada a: {$nuevoEstado}." : $res['error']);
        redirect("/ordenes/{$ordenId}");
    }

    public function agregarDetalle(int $ordenId): void {
        $this->autorizarAccesoOrden($ordenId);
        verify_csrf();

        $res = $this->ordenModel->agregarDetalle(
            $ordenId,
            (int) ($_POST['catalogo_id'] ?? 0),
            (int) ($_POST['cantidad'] ?? 0)
        );
        set_flash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Concepto agregado y total actualizado.' : $res['error']);
        redirect("/ordenes/{$ordenId}");
    }

    public function eliminarDetalle(int $ordenId): void {
        $this->autorizarAccesoOrden($ordenId);
        verify_csrf();

        $res = $this->ordenModel->eliminarDetalle($ordenId, (int) ($_POST['detalle_id'] ?? 0));
        set_flash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Concepto eliminado.' : $res['error']);
        redirect("/ordenes/{$ordenId}");
    }
}