<?php
class Catalogo {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listarTodos(): array {
        return $this->pdo->query(
            "SELECT * FROM catalogo ORDER BY tipo ASC, nombre ASC"
        )->fetchAll();
    }

    public function listarActivos(): array {
        return $this->pdo->query(
            "SELECT * FROM catalogo WHERE activo = 1 ORDER BY tipo ASC, nombre ASC"
        )->fetchAll();
    }

    public function crear(string $tipo, string $nombre, float $precio): array {
        $nombre = trim($nombre);
        if (!in_array($tipo, ['servicio', 'refaccion'], true) || $nombre === '' || $precio <= 0) {
            return ['ok' => false, 'error' => 'Indica tipo válido, nombre y un precio mayor a 0.'];
        }

        $stmt = $this->pdo->prepare(
            "INSERT INTO catalogo (tipo, nombre, precio_unitario, activo) VALUES (?, ?, ?, 1)"
        );
        $stmt->execute([$tipo, $nombre, $precio]);
        return ['ok' => true];
    }

    public function actualizarPrecio(int $id, string $nombre, float $precio): array {
        $nombre = trim($nombre);
        if ($id <= 0 || $nombre === '' || $precio <= 0) {
            return ['ok' => false, 'error' => 'El nombre no puede estar vacío y el precio debe ser mayor a 0.'];
        }

        $stmt = $this->pdo->prepare(
            "UPDATE catalogo SET nombre = ?, precio_unitario = ? WHERE id = ?"
        );
        $stmt->execute([$nombre, $precio, $id]);
        return ['ok' => true];
    }

    public function toggleActivo(int $id): bool {
        $stmt = $this->pdo->prepare("UPDATE catalogo SET activo = IF(activo = 1, 0, 1) WHERE id = ?");
        return $stmt->execute([$id]);
    }
}