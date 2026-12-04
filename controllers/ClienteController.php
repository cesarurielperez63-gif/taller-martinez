<?php
require_once __DIR__ . '/../models/Cliente.php';

class ClienteController {
    private Cliente $clienteModel;

    public function __construct(PDO $pdo) {
        $this->clienteModel = new Cliente($pdo);
    }

    public function index(): void {
        AuthMiddleware::requireRole(['admin']);
        $titulo = 'Clientes y Vehículos';
        $clientes = $this->clienteModel->listarConVehiculos();
        require __DIR__ . '/../views/admin/clientes.php';
    }

    public function crear(): void {
        AuthMiddleware::requireRole(['admin']);
        verify_csrf();

        $res = $this->clienteModel->crearConVehiculo($_POST);
        set_flash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Cliente y vehículo registrados.' : $res['error']);
        redirect('/admin/clientes');
    }

    public function agregarVehiculo(): void {
        AuthMiddleware::requireRole(['admin']);
        verify_csrf();

        $clienteId = (int) ($_POST['cliente_id'] ?? 0);
        $res = $this->clienteModel->agregarVehiculo($clienteId, $_POST);
        set_flash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Vehículo agregado al cliente.' : $res['error']);
        redirect('/admin/clientes');
    }
}