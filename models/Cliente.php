<?php
class Cliente {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listarConVehiculos(): array {
        $clientes = $this->pdo->query(
            "SELECT c.id, c.nombre, c.telefono, u.email, c.creado_en
             FROM clientes c
             LEFT JOIN usuarios u ON u.id = c.usuario_id
             ORDER BY c.id DESC"
        )->fetchAll();

        $vehiculos = $this->pdo->query(
            "SELECT id, cliente_id, placa, marca, modelo, anio FROM vehiculos ORDER BY id DESC"
        )->fetchAll();

        $porCliente = [];
        foreach ($vehiculos as $v) {
            $porCliente[$v['cliente_id']][] = $v;
        }

        foreach ($clientes as &$c) {
            $c['vehiculos'] = $porCliente[$c['id']] ?? [];
        }

        return $clientes;
    }

    public function listarTodosVehiculos(): array {
        return $this->pdo->query(
            "SELECT v.id, v.placa, v.marca, v.modelo, v.anio, c.nombre AS cliente_nombre
             FROM vehiculos v
             INNER JOIN clientes c ON c.id = v.cliente_id
             ORDER BY v.id DESC"
        )->fetchAll();
    }

    public function crearConVehiculo(array $data): array {
        $nombre   = trim($data['nombre'] ?? '');
        $telefono = trim($data['telefono'] ?? '');
        $email    = strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';
        $placa    = strtoupper(trim($data['placa'] ?? ''));
        $marca    = trim($data['marca'] ?? '');
        $modelo   = trim($data['modelo'] ?? '');
        $anio     = (int) ($data['anio'] ?? 0);

        if ($nombre === '' || $telefono === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            return ['ok' => false, 'error' => 'Verifica nombre, teléfono, correo válido y contraseña (mín. 6 caracteres).'];
        }
        if ($placa === '' || $marca === '' || $modelo === '' || $anio < 1950 || $anio > (int) date('Y') + 1) {
            return ['ok' => false, 'error' => 'Verifica los datos del vehículo (placa, marca, modelo y año válido).'];
        }

        $chkPlaca = $this->pdo->prepare("SELECT id FROM vehiculos WHERE placa = ? LIMIT 1");
        $chkPlaca->execute([$placa]);
        if ($chkPlaca->fetch()) {
            return ['ok' => false, 'error' => "La placa {$placa} ya está registrada. No se permiten duplicados."];
        }

        $chkEmail = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = ? LIMIT 1");
        $chkEmail->execute([$email]);
        if ($chkEmail->fetch()) {
            return ['ok' => false, 'error' => "El correo {$email} ya está registrado."];
        }

        try {
            $this->pdo->beginTransaction();

            $stmtU = $this->pdo->prepare(
                "INSERT INTO usuarios (nombre, email, password_hash, rol, activo) VALUES (?, ?, ?, 'cliente', 1)"
            );
            $stmtU->execute([$nombre, $email, password_hash($password, PASSWORD_BCRYPT)]);
            $usuarioId = (int) $this->pdo->lastInsertId();

            $stmtC = $this->pdo->prepare(
                "INSERT INTO clientes (usuario_id, nombre, telefono) VALUES (?, ?, ?)"
            );
            $stmtC->execute([$usuarioId, $nombre, $telefono]);
            $clienteId = (int) $this->pdo->lastInsertId();

            $stmtV = $this->pdo->prepare(
                "INSERT INTO vehiculos (cliente_id, placa, marca, modelo, anio) VALUES (?, ?, ?, ?, ?)"
            );
            $stmtV->execute([$clienteId, $placa, $marca, $modelo, $anio]);

            $this->pdo->commit();
            return ['ok' => true];
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log('Error crearConVehiculo: ' . $e->getMessage());
            return ['ok' => false, 'error' => 'No se pudo guardar el registro. Verifica si la placa o correo ya existen.'];
        }
    }

    public function agregarVehiculo(int $clienteId, array $data): array {
        $placa  = strtoupper(trim($data['placa'] ?? ''));
        $marca  = trim($data['marca'] ?? '');
        $modelo = trim($data['modelo'] ?? '');
        $anio   = (int) ($data['anio'] ?? 0);

        if ($clienteId <= 0 || $placa === '' || $marca === '' || $modelo === '' || $anio < 1950 || $anio > (int) date('Y') + 1) {
            return ['ok' => false, 'error' => 'Completa todos los campos del vehículo con un año válido.'];
        }

        $chk = $this->pdo->prepare("SELECT id FROM vehiculos WHERE placa = ? LIMIT 1");
        $chk->execute([$placa]);
        if ($chk->fetch()) {
            return ['ok' => false, 'error' => "La placa {$placa} ya está registrada en el sistema."];
        }

        $stmt = $this->pdo->prepare(
            "INSERT INTO vehiculos (cliente_id, placa, marca, modelo, anio) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$clienteId, $placa, $marca, $modelo, $anio]);
        return ['ok' => true];
    }
}