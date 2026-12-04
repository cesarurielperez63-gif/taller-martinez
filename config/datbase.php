<?php
$envPath = __DIR__ . '/.env.php';
$env = file_exists($envPath) ? require $envPath : [
    'DB_HOST' => '127.0.0.1',
    'DB_NAME' => 'taller_martinez',
    'DB_USER' => 'root',
    'DB_PASS' => '',
];

try {
    $pdo = new PDO(
        "mysql:host={$env['DB_HOST']};dbname={$env['DB_NAME']};charset=utf8mb4",
        $env['DB_USER'],
        $env['DB_PASS'],
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log('Error DB: ' . $e->getMessage());
    http_response_code(500);
    exit('Error interno de conexión a la base de datos.');
}