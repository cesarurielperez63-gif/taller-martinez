<?php
class Orden {
    private PDO $pdo;

    public const TRANSICIONES_TALLER = [
        'Recibido'       => 'En diagnóstico',
        'En diagnóstico' => 'Esperando aprobación',
        'Pausada'        => 'Esperando aprobación',
        'En reparación'  => 'Listo',
        'Listo'          => 'Entregado',
    ];

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listarTodas(?string $estado = null): array {
        $sql = "SELECT o.*, v.placa, v.marca, v.modelo, v.anio,
                       c.nombre AS cliente_nombre, u.nombre AS mecanico_nombre
                FROM ordenes o
                INNER JOIN vehiculos v ON v.id = o.vehiculo_id
                INNER JOIN clientes c ON c.id = v.cliente_id
                INNER JOIN usuarios u ON u.id = o.mecanico_id";
        $params = [];
        if ($estado && $estado !== '') {
            $sql .= " WHERE o.estado = ?";
            $params[] = $estado;
        }
        $sql .= " ORDER BY o.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function listarPorMecanico(int $mecanicoId): array {
        $stmt = $this->pdo->prepare(
            "SELECT o.*, v.placa, v.marca, v.modelo, v.anio, c.nombre AS cliente_nombre
             FROM ordenes o
             INNER JOIN vehiculos v ON v.id = o.vehiculo_id
             INNER JOIN clientes c ON c.id = v.cliente_id
             WHERE o.mecanico_id = ?
             ORDER BY FIELD(o.estado, 'En reparación', 'En diagnóstico', 'Recibido', 'Pausada', 'Esperando aprobación', 'Listo', 'Entregado'), o.id DESC"
        );
        $stmt->execute([$mecanicoId]);
        return $stmt->fetchAll();
    }

    public function listarPorClienteUsuario(int $usuarioId): array {
        $stmt = $this->pdo->prepare(
            "SELECT o.*, v.placa, v.marca, v.modelo, v.anio, u.nombre AS mecanico_nombre
             FROM ordenes o
             INNER JOIN vehiculos v ON v.id = o.vehiculo_id
             INNER JOIN clientes c ON c.id = v.cliente_id
             INNER JOIN usuarios u ON u.id = o.mecanico_id
             WHERE c.usuario_id = ?
             ORDER BY FIELD(o.estado, 'Esperando aprobación', 'Listo', 'En reparación', 'En diagnóstico', 'Pausada', 'Recibido', 'Entregado'), o.id DESC"
        );
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll();
    }

    public function listarVehiculosPorClienteUsuario(int $usuarioId): array {
        $stmt = $this->pdo->prepare(
            "SELECT v.*, COUNT(o.id) AS total_ordenes
             FROM vehiculos v
             INNER JOIN clientes c ON c.id = v.cliente_id
             LEFT JOIN ordenes o ON o.vehiculo_id = v.id
             WHERE c.usuario_id = ?
             GROUP BY v.id
             ORDER BY v.id DESC"
        );
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll();
    }

    public function obtenerVehiculoConDueno(int $vehiculoId): ?array {
        $stmt = $this->pdo->prepare(
            "SELECT v.*, c.nombre AS cliente_nombre, c.telefono AS cliente_telefono, c.usuario_id
             FROM vehiculos v
             INNER JOIN clientes c ON c.id = v.cliente_id
             WHERE v.id = ? LIMIT 1"
        );
        $stmt->execute([$vehiculoId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function historialPorVehiculo(int $vehiculoId, ?string $fechaInicio = null, ?string $fechaFin = null): array {
        $sql = "SELECT o.*, u.nombre AS mecanico_nombre
                FROM ordenes o
                INNER JOIN usuarios u ON u.id = o.mecanico_id
                WHERE o.vehiculo_id = ?";
        $params = [$vehiculoId];

        if ($fechaInicio && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaInicio)) {
            $sql .= " AND DATE(o.creado_en) >= ?";
            $params[] = $fechaInicio;
        }
        if ($fechaFin && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaFin)) {
            $sql .= " AND DATE(o.creado_en) <= ?";
            $params[] = $fechaFin;
        }

        $sql .= " ORDER BY o.creado_en DESC, o.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtenerDetalleCompleto(int $ordenId): ?array {
        $stmt = $this->pdo->prepare(
            "SELECT o.*, v.placa, v.marca, v.modelo, v.anio,
                    c.id AS cliente_id, c.nombre AS cliente_nombre, c.telefono AS cliente_telefono,
                    c.usuario_id AS cliente_usuario_id,
                    u.nombre AS mecanico_nombre
             FROM ordenes o
             INNER JOIN vehiculos v ON v.id = o.vehiculo_id
             INNER JOIN clientes c ON c.id = v.cliente_id
             INNER JOIN usuarios u ON u.id = o.mecanico_id
             WHERE o.id = ? LIMIT 1"
        );
        $stmt->execute([$ordenId]);
        $orden = $stmt->fetch();
        if (!$orden) return null;

        $stmtDet = $this->pdo->prepare(
            "SELECT d.*, cat.tipo, cat.nombre AS concepto_nombre
             FROM orden_detalles d
             INNER JOIN catalogo cat ON cat.id = d.catalogo_id
             WHERE d.orden_id = ?
             ORDER BY d.id ASC"
        );
        $stmtDet->execute([$ordenId]);
        $orden['detalles'] = $stmtDet->fetchAll();

        $stmtFotos = $this->pdo->prepare(
            "SELECT * FROM orden_fotos WHERE orden_id = ? ORDER BY id ASC"
        );
        $stmtFotos->execute([$ordenId]);
        $orden['fotos'] = $stmtFotos->fetchAll();

        $stmtBit = $this->pdo->prepare(
            "SELECT b.*, u.nombre AS usuario_nombre, u.rol AS usuario_rol
             FROM orden_bitacora b
             INNER JOIN usuarios u ON u.id = b.usuario_id
             WHERE b.orden_id = ?
             ORDER BY b.fecha DESC, b.id DESC"
        );
        $stmtBit->execute([$ordenId]);
        $orden['bitacora'] = $stmtBit->fetchAll();

        return $orden;
    }

    public function crear(array $data, ?array $files, int $creadorId): array {
        $vehiculoId = (int) ($data['vehiculo_id'] ?? 0);
        $mecanicoId = (int) ($data['mecanico_id'] ?? 0);
        $kilometraje = filter_var($data['kilometraje'] ?? null, FILTER_VALIDATE_INT);
        $falla = trim($data['falla_reportada'] ?? '');

        if ($vehiculoId <= 0 || $mecanicoId <= 0 || $kilometraje === false || $kilometraje < 0 || $falla === '') {
            return ['ok' => false, 'error' => 'Completa vehículo, mecánico activo, kilometraje válido y falla reportada.'];
        }

        $chkVeh = $this->pdo->prepare("SELECT id FROM vehiculos WHERE id = ? LIMIT 1");
        $chkVeh->execute([$vehiculoId]);
        if (!$chkVeh->fetch()) {
            return ['ok' => false, 'error' => 'El vehículo seleccionado no existe.'];
        }

        $chkMec = $this->pdo->prepare("SELECT id FROM usuarios WHERE id = ? AND rol = 'mecanico' AND activo = 1 LIMIT 1");
        $chkMec->execute([$mecanicoId]);
        if (!$chkMec->fetch()) {
            return ['ok' => false, 'error' => 'Debes asignar un mecánico activo.'];
        }

        $fotosValidadas = [];
        if ($files && isset($files['name']) && is_array($files['name'])) {
            $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
            $finfo = new finfo(FILEINFO_MIME_TYPE);

            for ($i = 0; $i < count($files['name']); $i++) {
                if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                    return ['ok' => false, 'error' => 'Error al subir una de las fotos. Verifica que pese máximo 2 MB.'];
                }
                if ($files['size'][$i] > 2 * 1024 * 1024) {
                    return ['ok' => false, 'error' => 'Cada foto debe pesar máximo 2 MB.'];
                }
                $mime = $finfo->file($files['tmp_name'][$i]);
                if (!isset($permitidos[$mime])) {
                    return ['ok' => false, 'error' => 'Solo se permiten imágenes en formato JPG o PNG.'];
                }
                $fotosValidadas[] = [
                    'tmp' => $files['tmp_name'][$i],
                    'ext' => $permitidos[$mime],
                ];
            }

            if (count($fotosValidadas) > 5) {
                return ['ok' => false, 'error' => 'Solo se permiten máximo 5 fotos por orden.'];
            }
        }

        $archivosMovidos = [];
        try {
            $this->pdo->beginTransaction();

            $folioTemp = 'TMP-' . bin2hex(random_bytes(5));
            $stmt = $this->pdo->prepare(
                "INSERT INTO ordenes (folio, vehiculo_id, mecanico_id, kilometraje, falla_reportada, estado)
                 VALUES (?, ?, ?, ?, ?, 'Recibido')"
            );
            $stmt->execute([$folioTemp, $vehiculoId, $mecanicoId, $kilometraje, $falla]);
            $ordenId = (int) $this->pdo->lastInsertId();

            $folio = sprintf('TM-%s-%04d', date('Y'), $ordenId);
            $this->pdo->prepare("UPDATE ordenes SET folio = ? WHERE id = ?")->execute([$folio, $ordenId]);

            $this->pdo->prepare(
                "INSERT INTO orden_bitacora (orden_id, usuario_id, estado_anterior, estado_nuevo, nota)
                 VALUES (?, ?, NULL, 'Recibido', 'Vehículo recibido y orden generada')"
            )->execute([$ordenId, $creadorId]);

            $uploadDir = __DIR__ . '/../public/uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $stmtFoto = $this->pdo->prepare("INSERT INTO orden_fotos (orden_id, ruta_archivo) VALUES (?, ?)");
            foreach ($fotosValidadas as $f) {
                $nombreSeguro = "ord_{$ordenId}_" . bin2hex(random_bytes(8)) . '.' . $f['ext'];
                $destino = $uploadDir . '/' .$nombreSeguro;
                if (!move_uploaded_file($f['tmp'],$destino)) {
                    throw new RuntimeException('No se pudo guardar una imagen en el servidor.');
                }
                $archivosMovidos[] =$destino;
                $stmtFoto->execute([$ordenId, '/uploads/' .$nombreSeguro]);
            }

            $this->pdo->commit();
            return ['ok' => true, 'id' => $ordenId, 'folio' =>$folio];
        } catch (Throwable $e) {$this->pdo->rollBack();
            foreach ($archivosMovidos as$ruta) {
                if (file_exists($ruta)) unlink($ruta);
            }
            error_log('Error crear orden: ' . $e->getMessage());
            return ['ok' => false, 'error' => 'No se pudo crear la orden de servicio.'];
        }
    }

    public function guardarDiagnostico(int $ordenId, string$diagnostico): array {
        $diagnostico = trim($diagnostico);
        $stmt =$this->pdo->prepare("SELECT estado FROM ordenes WHERE id = ? LIMIT 1");
        $stmt->execute([$ordenId]);
        $estado =$stmt->fetchColumn();

        if (!$estado) return ['ok' => false, 'error' => 'Orden no encontrada.'];
        if ($estado === 'Entregado') return ['ok' => false, 'error' => 'No se puede editar una orden ya entregada.'];

        $this->pdo->prepare("UPDATE ordenes SET diagnostico = ? WHERE id = ?")
            ->execute([$diagnostico,$ordenId]);
        return ['ok' => true];
    }

    public function avanzarEstado(int $ordenId, string $nuevoEstado, int$usuarioId, string $nota = ''): array {
        $stmt =$this->pdo->prepare("SELECT estado FROM ordenes WHERE id = ? LIMIT 1");
        $stmt->execute([$ordenId]);
        $estadoActual =$stmt->fetchColumn();

        if (!$estadoActual) {
            return ['ok' => false, 'error' => 'Orden no encontrada.'];
        }

        $siguientePermitido = self::TRANSICIONES_TALLER[$estadoActual] ?? null;
        if ($siguientePermitido !==$nuevoEstado) {
            return ['ok' => false, 'error' => "Transición no permitida: desde '{$estadoActual}' no puedes pasar a '{$nuevoEstado}'."];
        }

        try {
            $this->pdo->beginTransaction();

            if ($estadoActual === 'Pausada' &&$nuevoEstado === 'Esperando aprobación') {
                $this->pdo->prepare(
                    "UPDATE ordenes SET estado = ?, decision_cliente = 'pendiente', motivo_rechazo = NULL, fecha_decision = NULL WHERE id = ?"
                )->execute([$nuevoEstado,$ordenId]);
            } else {
                $this->pdo->prepare("UPDATE ordenes SET estado = ? WHERE id = ?")
                    ->execute([$nuevoEstado,$ordenId]);
            }

            $notaFinal = trim($nota) !== '' ? trim($nota) : "Cambio de etapa a {$nuevoEstado}";
            $this->pdo->prepare(
                "INSERT INTO orden_bitacora (orden_id, usuario_id, estado_anterior, estado_nuevo, nota)
                 VALUES (?, ?, ?, ?, ?)"
            )->execute([$ordenId,$usuarioId, $estadoActual,$nuevoEstado, $notaFinal]);

            $this->pdo->commit();
            return ['ok' => true];
        } catch (Throwable $e) {$this->pdo->rollBack();
            error_log('Error avanzarEstado: ' . $e->getMessage());
            return ['ok' => false, 'error' => 'No se pudo actualizar el estado.'];
        }
    }

    // HU7: Aprobación o rechazo del presupuesto por el cliente dueño de la orden
    public function registrarDecisionCliente(int $ordenId, int$usuarioId, string $decision, ?string $motivo = null): array {
        $stmt =$this->pdo->prepare(
            "SELECT o.estado, c.usuario_id AS cliente_usuario_id
             FROM ordenes o
             INNER JOIN vehiculos v ON v.id = o.vehiculo_id
             INNER JOIN clientes c ON c.id = v.cliente_id
             WHERE o.id = ? LIMIT 1"
        );
        $stmt->execute([$ordenId]);
        $orden =$stmt->fetch();

        if (!$orden || (int) $orden['cliente_usuario_id'] !==$usuarioId) {
            return ['ok' => false, 'error' => 'No tienes permiso para responder esta orden.'];
        }
        if ($orden['estado'] !== 'Esperando aprobación') {
            return ['ok' => false, 'error' => 'Esta orden no está en espera de aprobación.'];
        }

        $motivoLimpio = trim($motivo ?? '');
        if ($decision === 'rechazado' &&$motivoLimpio === '') {
            return ['ok' => false, 'error' => 'Debes indicar el motivo del rechazo para pausar la orden.'];
        }

        $nuevoEstado = ($decision === 'aprobado') ? 'En reparación' : 'Pausada';
        $notaBitacora = ($decision === 'aprobado')
            ? 'Presupuesto aprobado por el cliente'
            : 'Presupuesto rechazado por el cliente: ' . $motivoLimpio;

        try {
            $this->pdo->beginTransaction();

            $this->pdo->prepare(
                "UPDATE ordenes
                 SET estado = ?, decision_cliente = ?, motivo_rechazo = ?, fecha_decision = NOW()
                 WHERE id = ?"
            )->execute([
                $nuevoEstado,
                $decision,$decision === 'rechazado' ? $motivoLimpio : null,$ordenId,
            ]);

            $this->pdo->prepare(
                "INSERT INTO orden_bitacora (orden_id, usuario_id, estado_anterior, estado_nuevo, nota)
                 VALUES (?, ?, 'Esperando aprobación', ?, ?)"
            )->execute([$ordenId, $usuarioId,$nuevoEstado, $notaBitacora]);

            $this->pdo->commit();
            return ['ok' => true];
        } catch (Throwable $e) {$this->pdo->rollBack();
            error_log('Error registrarDecisionCliente: ' . $e->getMessage());
            return ['ok' => false, 'error' => 'No se pudo registrar tu decisión.'];
        }
    }

    public function agregarDetalle(int $ordenId, int $catalogoId, int$cantidad): array {
        if ($cantidad <= 0) {
            return ['ok' => false, 'error' => 'La cantidad debe ser un número entero mayor a 0.'];
        }

        $estado =$this->pdo->prepare("SELECT estado FROM ordenes WHERE id = ? LIMIT 1");
        $estado->execute([$ordenId]);
        $est =$estado->fetchColumn();
        if (!$est ||$est === 'Entregado') {
            return ['ok' => false, 'error' => 'No se pueden agregar conceptos a esta orden.'];
        }

        $stmtCat =$this->pdo->prepare("SELECT precio_unitario FROM catalogo WHERE id = ? AND activo = 1 LIMIT 1");
        $stmtCat->execute([$catalogoId]);
        $precio =$stmtCat->fetchColumn();
        if ($precio === false) {
            return ['ok' => false, 'error' => 'El concepto elegido no está disponible en el catálogo.'];
        }

        try {
            $this->pdo->beginTransaction();$this->pdo->prepare(
                "INSERT INTO orden_detalles (orden_id, catalogo_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)"
            )->execute([$ordenId,$catalogoId, $cantidad,$precio]);

            $this->recalcularTotal($ordenId);$this->pdo->commit();
            return ['ok' => true];
        } catch (Throwable $e) {$this->pdo->rollBack();
            error_log('Error agregarDetalle: ' . $e->getMessage());
            return ['ok' => false, 'error' => 'No se pudo agregar el concepto.'];
        }
    }

    public function eliminarDetalle(int $ordenId, int$detalleId): array {
        $stmt =$this->pdo->prepare("SELECT estado FROM ordenes WHERE id = ? LIMIT 1");
        $stmt->execute([$ordenId]);
        $est =$stmt->fetchColumn();
        if (!$est ||$est === 'Entregado') {
            return ['ok' => false, 'error' => 'No se puede modificar una orden entregada.'];
        }

        try {
            $this->pdo->beginTransaction();$this->pdo->prepare("DELETE FROM orden_detalles WHERE id = ? AND orden_id = ?")
                ->execute([$detalleId, $ordenId]);$this->recalcularTotal($ordenId);$this->pdo->commit();
            return ['ok' => true];
        } catch (Throwable $e) {$this->pdo->rollBack();
            return ['ok' => false, 'error' => 'No se pudo eliminar el concepto.'];
        }
    }

    // HU9: Métricas ejecutivas para el Dashboard de Don Ernesto
    public function obtenerMetricasDashboard(): array {
        $resumen =$this->pdo->query(
            "SELECT
                COUNT(*) AS total_ordenes,
                SUM(CASE WHEN estado != 'Entregado' THEN 1 ELSE 0 END) AS ordenes_activas,
                SUM(CASE WHEN estado = 'Esperando aprobación' THEN 1 ELSE 0 END) AS esperando_aprobacion,
                SUM(CASE WHEN estado = 'Listo' THEN 1 ELSE 0 END) AS listas_entrega,
                COALESCE(SUM(CASE WHEN estado = 'Entregado' AND YEAR(actualizado_en) = YEAR(CURDATE()) AND MONTH(actualizado_en) = MONTH(CURDATE()) THEN total ELSE 0 END), 0) AS ingresos_mes,
                COALESCE(SUM(CASE WHEN estado = 'Entregado' THEN total ELSE 0 END), 0) AS ingresos_totales,
                COALESCE(SUM(CASE WHEN estado != 'Entregado' THEN total ELSE 0 END), 0) AS monto_en_proceso
             FROM ordenes"
        )->fetch();

        $porEstadoRows =$this->pdo->query(
            "SELECT estado, COUNT(*) AS cantidad FROM ordenes GROUP BY estado"
        )->fetchAll();
        $porEstado = [];
        foreach ($porEstadoRows as $r) {$porEstado[$r['estado']] = (int)$r['cantidad'];
        }

        $cargaMecanicos =$this->pdo->query(
            "SELECT u.nombre,
                    COUNT(CASE WHEN o.estado != 'Entregado' THEN o.id END) AS activas,
                    COUNT(CASE WHEN o.estado = 'Entregado' THEN o.id END) AS entregadas
             FROM usuarios u
             LEFT JOIN ordenes o ON o.mecanico_id = u.id
             WHERE u.rol = 'mecanico' AND u.activo = 1
             GROUP BY u.id, u.nombre
             ORDER BY activas DESC, u.nombre ASC"
        )->fetchAll();

        $recientes =$this->pdo->query(
            "SELECT o.id, o.folio, o.estado, o.total, o.creado_en,
                    v.placa, v.marca, v.modelo, c.nombre AS cliente_nombre, u.nombre AS mecanico_nombre
             FROM ordenes o
             INNER JOIN vehiculos v ON v.id = o.vehiculo_id
             INNER JOIN clientes c ON c.id = v.cliente_id
             INNER JOIN usuarios u ON u.id = o.mecanico_id
             ORDER BY o.id DESC
             LIMIT 5"
        )->fetchAll();

        return [
            'resumen'         => $resumen,
            'por_estado'      => $porEstado,
            'carga_mecanicos' => $cargaMecanicos,
            'recientes'       => $recientes,
        ];
    }

    private function recalcularTotal(int $ordenId): void {$this->pdo->prepare(
            "UPDATE ordenes
             SET total = (SELECT COALESCE(SUM(subtotal), 0) FROM orden_detalles WHERE orden_id = ?)
             WHERE id = ?"
        )->execute([$ordenId,$ordenId]);
    }
}