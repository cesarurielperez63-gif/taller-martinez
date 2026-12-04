<?php
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit('Este script solo puede ejecutarse desde la terminal.');
}

require __DIR__ . '/../config/database.php';

$usuarios = [
    ['Ernesto Martínez', 'admin@tallermartinez.lat', 'Admin123!', 'admin'],
    ['Luis Hernández', 'luis@tallermartinez.lat', 'Mecanico123!', 'mecanico'],
    ['Mariana López', 'mariana@tallermartinez.lat', 'Cliente123!', 'cliente'],
];

$stmtUser = $pdo->prepare(
    "INSERT IGNORE INTO usuarios (nombre, email, password_hash, rol) VALUES (?, ?, ?, ?)"
);

foreach ($usuarios as [$nombre, $email, $pass, $rol]) {
    $stmtUser->execute([$nombre, $email, password_hash($pass, PASSWORD_BCRYPT), $rol]);
}

// Vincular cliente Mariana y un vehículo inicial
$marianaId = $pdo->query("SELECT id FROM usuarios WHERE email = 'mariana@tallermartinez.lat'")->fetchColumn();
if ($marianaId) {
    $pdo->prepare("INSERT IGNORE INTO clientes (usuario_id, nombre, telefono) VALUES (?, ?, ?)")
        ->execute([$marianaId, 'Mariana López', '7821234567']);
    $clienteId = $pdo->query("SELECT id FROM clientes WHERE usuario_id = {$marianaId}")->fetchColumn();
    if ($clienteId) {
        $pdo->prepare("INSERT IGNORE INTO vehiculos (cliente_id, placa, marca, modelo, anio) VALUES (?, ?, ?, ?, ?)")
            ->execute([$clienteId, 'YZA-452-B', 'Nissan', 'Versa', 2020]);
    }
}

// Catálogo base (servicios y refacciones)
$catalogoBase = [
    ['servicio', 'Diagnóstico por escáner OBD-II', 350.00],
    ['servicio', 'Afinación mayor (mano de obra)', 950.00],
    ['servicio', 'Cambio de balatas delanteras', 450.00],
    ['refaccion', 'Aceite sintético 5W-30 (4L)', 780.00],
    ['refaccion', 'Filtro de aceite original', 165.00],
    ['refaccion', 'Juego de balatas cerámicas', 890.00],
];

$existeCatalogo = (int) $pdo->query("SELECT COUNT(*) FROM catalogo")->fetchColumn();
if ($existeCatalogo === 0) {
    $stmtCat = $pdo->prepare("INSERT INTO catalogo (tipo, nombre, precio_unitario) VALUES (?, ?, ?)");
    foreach ($catalogoBase as $item) {
        $stmtCat->execute($item);
    }
}

echo "Datos semilla cargados correctamente.\n";