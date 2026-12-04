<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Panel de Administración · Don Ernesto</h1>
    <a href="/admin/ordenes/crear" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2.5 rounded-lg text-sm">
        + Nueva Orden de Servicio
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <a href="/admin/ordenes" class="bg-white p-6 rounded-xl shadow hover:shadow-md border border-blue-200 transition">
        <div class="text-2xl mb-2">🛠️</div>
        <h2 class="font-bold text-lg">Órdenes de Servicio</h2>
        <p class="text-sm text-slate-500 mt-1">Ver recepción, estados, fotos, diagnósticos y bitácoras.</p>
    </a>
    <a href="/admin/clientes" class="bg-white p-6 rounded-xl shadow hover:shadow-md border border-slate-200 transition">
        <div class="text-2xl mb-2">🚗</div>
        <h2 class="font-bold text-lg">Clientes y Vehículos</h2>
        <p class="text-sm text-slate-500 mt-1">Registrar clientes, múltiples autos y evitar placas repetidas.</p>
    </a>
    <a href="/admin/mecanicos" class="bg-white p-6 rounded-xl shadow hover:shadow-md border border-slate-200 transition">
        <div class="text-2xl mb-2">🧑‍🔧</div>
        <h2 class="font-bold text-lg">Mecánicos</h2>
        <p class="text-sm text-slate-500 mt-1">Crear cuentas de mecánicos y activar o desactivar accesos.</p>
    </a>
    <a href="/admin/catalogo" class="bg-white p-6 rounded-xl shadow hover:shadow-md border border-slate-200 transition">
        <div class="text-2xl mb-2">📋</div>
        <h2 class="font-bold text-lg">Catálogo y Precios</h2>
        <p class="text-sm text-slate-500 mt-1">Administrar servicios, refacciones y precios unitarios.</p>
    </a>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>