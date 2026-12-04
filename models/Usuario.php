<?php
class Usuario {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function autenticar(string $email, string $password): array {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = ? LIMIT 1");
        $stmt->execute([strtolower(trim($email))]);
        $user = $stmt->fetch();

        if (!$user || !$user['activo']) {
            return ['ok' => false, 'error' => 'Credenciales inválidas o cuenta desactivada.'];
        }

        if ($user['bloqueado_hasta'] && strtotime($user['bloqueado_hasta']) > time()) {
            $minutos = ceil((strtotime($user['bloqueado_hasta']) - time()) / 60);
            return ['ok' => false, 'error' => "Cuenta bloqueada temporalmente. Intenta de nuevo en {$minutos} min."];
        }

        if (!password_verify($password, $user['password_hash'])) {
            $intentos = (int) $user['intentos_fallidos'] + 1;
            $bloqueadoHasta = ($intentos >= 5) ? date('Y-m-d H:i:s', strtotime('+15 minutes')) : null;
            $nuevoContador = ($intentos >= 5) ? 0 : $intentos;

            $upd = $this->pdo->prepare(
                "UPDATE usuarios SET intentos_fallidos = ?, bloqueado_hasta = ? WHERE id = ?"
            );
            $upd->execute([$nuevoContador, $bloqueadoHasta, $user['id']]);

            $msg = $bloqueadoHasta
                ? 'Has superado 5 intentos fallidos. Tu cuenta fue bloqueada por 15 minutos.'
                : "Contraseña incorrecta. Intento {$intentos} de 5.";

            return ['ok' => false, 'error' => $msg];
        }

        $this->pdo->prepare(
            "UPDATE usuarios SET intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id = ?"
        )->execute([$user['id']]);

        session_regenerate_id(true);

        return [
            'ok' => true,
            'user' => [
                'id'     => (int) $user['id'],
                'nombre' => $user['nombre'],
                'email'  => $user['email'],
                'rol'    => $user['rol'],
            ],
        ];
    }

    public function listarMecanicos(): array {
        $stmt = $this->pdo->query(
            "SELECT id, nombre, email, activo, creado_en FROM usuarios WHERE rol = 'mecanico' ORDER BY id DESC"
        );
        return $stmt->fetchAll();
    }

    public function listarMecanicosActivos(): array {
        $stmt = $this->pdo->query(
            "SELECT id, nombre, email FROM usuarios WHERE rol = 'mecanico' AND activo = 1 ORDER BY nombre ASC"
        );
        return $stmt->fetchAll();
    }

    public function crearMecanico(string $nombre, string $email, string $password): array {
        $email = strtolower(trim($email));
        $nombre = trim($nombre);

        if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            return ['ok' => false, 'error' => 'Completa nombre, correo válido y contraseña de al menos 6 caracteres.'];
        }

        $existe = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = ? LIMIT 1");
        $existe->execute([$email]);
        if ($existe->fetch()) {
            return ['ok' => false, 'error' => 'Ya existe una cuenta registrada con ese correo.'];
        }

        $stmt = $this->pdo->prepare(
            "INSERT INTO usuarios (nombre, email, password_hash, rol, activo) VALUES (?, ?, ?, 'mecanico', 1)"
        );
        $stmt->execute([$nombre, $email, password_hash($password, PASSWORD_BCRYPT)]);

        return ['ok' => true];
    }

    public function toggleMecanico(int $id): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE usuarios SET activo = IF(activo = 1, 0, 1) WHERE id = ? AND rol = 'mecanico'"
        );
        return $stmt->execute([$id]);
    }
}