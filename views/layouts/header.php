<?php $user = $_SESSION['user'] ?? null; $flash = get_flash(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo ?? 'Taller Martínez') ?> · Taller Martínez</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col">
<?php if ($user): ?>
<header class="bg-slate-900 text-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-4">
            <a href="<?= e(home_by_role($user['rol'])) ?>" class="font-bold text-lg tracking-tight">
                🔧 Taller Martínez
            </a>
            <?php if ($user['rol'] === 'admin'): ?>
                <nav class="flex flex-wrap gap-3 text-sm text-slate-200">
                    <a href="/admin" class="hover:text-white">Dashboard</a>
                    <a href="/admin/ordenes" class="hover:text-white font-semibold text-blue-300">Órdenes</a>
                    <a href="/admin/clientes" class="hover:text-white">Clientes</a>
                    <a href="/admin/mecanicos" class="hover:text-white">Mecánicos</a>
                    <a href="/admin/catalogo" class="hover:text-white">Catálogo</a>
                </nav>
            <?php elseif ($user['rol'] === 'mecanico'): ?>
                <nav class="flex flex-wrap gap-3 text-sm text-slate-200">
                    <a href="/mecanico" class="hover:text-white font-semibold text-blue-300">Mis Órdenes</a>
                </nav>
            <?php elseif ($user['rol'] === 'cliente'): ?>
                <nav class="flex flex-wrap gap-3 text-sm text-slate-200">
                    <a href="/cliente" class="hover:text-white font-semibold text-blue-300">Mis Vehículos y Órdenes</a>
                </nav>
            <?php endif; ?>
        </div>
        <div class="flex items-center gap-3 text-sm">
            <span class="px-2.5 py-1 rounded-full bg-slate-700 capitalize">
                <?= e($user['nombre']) ?> (<?= e($user['rol']) ?>)
            </span>
            <form method="POST" action="/logout">
                <?= csrf_field() ?>
                <button class="bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded font-medium">
                    Salir
                </button>
            </form>
        </div>
    </div>
</header>
<?php endif; ?>

<main class="flex-1 max-w-6xl w-full mx-auto px-4 py-6">
    <?php if ($flash): ?>
        <div class="mb-4 p-4 rounded-lg text-sm font-medium <?= $flash['type'] === 'error' ? 'bg-red-100 text-red-800 border border-red-300' : 'bg-emerald-100 text-emerald-800 border border-emerald-300' ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>