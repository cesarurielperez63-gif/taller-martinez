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

        // Login exitoso: reiniciar contador y regenerar ID de sesión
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
}