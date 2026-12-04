<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="text-2xl font-bold mb-6">Clientes y Vehículos</h1>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white p-5 rounded-xl shadow border border-slate-200">
        <h2 class="font-bold text-lg mb-4">Registrar nuevo cliente y vehículo</h2>
        <form method="POST" action="/admin/clientes/crear" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <?= csrf_field() ?>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nombre del cliente</label>
                <input type="text" name="nombre" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Teléfono</label>
                <input type="text" name="telefono" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Correo (para portal cliente)</label>
                <input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Contraseña de acceso (mín. 6)</label>
                <input type="password" name="password" minlength="6" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <hr class="sm:col-span-2 my-1">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Placa (única)</label>
                <input type="text" name="placa" required placeholder="ABC-123-D" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm uppercase">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Año</label>
                <input type="number" name="anio" min="1950" max="<?= (int) date('Y') + 1 ?>" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Marca</label>
                <input type="text" name="marca" required placeholder="Toyota" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Modelo</label>
                <input type="text" name="modelo" required placeholder="Corolla" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <button class="sm:col-span-2 mt-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm">
                Guardar cliente y vehículo
            </button>
        </form>
    </div>

    <div class="bg-white p-5 rounded-xl shadow border border-slate-200 h-fit">
        <h2 class="font-bold text-lg mb-4">Agregar vehículo a cliente existente</h2>
        <form method="POST" action="/admin/vehiculos/crear" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <?= csrf_field() ?>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Seleccionar cliente</label>
                <select name="cliente_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white">
                    <option value="">-- Elige un cliente --</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= (int) $c['id'] ?>"><?= e($c['nombre']) ?> (<?= e($c['telefono']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Placa</label>
                <input type="text" name="placa" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm uppercase">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Año</label>
                <input type="number" name="anio" min="1950" max="<?= (int) date('Y') + 1 ?>" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Marca</label>
                <input type="text" name="marca" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Modelo</label>
                <input type="text" name="modelo" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <button class="sm:col-span-2 mt-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2.5 rounded-lg text-sm">
                Agregar vehículo
            </button>
        </form>
    </div>
</div>

<div class="bg-white p-5 rounded-xl shadow border border-slate-200">
    <h2 class="font-bold text-lg mb-4">Directorio registrado</h2>
    <div class="space-y-4">
        <?php foreach ($clientes as $c): ?>
            <div class="border border-slate-200 rounded-lg p-4">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-2">
                    <div>
                        <h3 class="font-bold text-slate-900"><?= e($c['nombre']) ?></h3>
                        <p class="text-xs text-slate-500">Tel: <?= e($c['telefono']) ?> · Correo: <?= e($c['email'] ?? 'Sin cuenta') ?></p>
                    </div>
                    <span class="text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded-full font-medium">
                        <?= count($c['vehiculos']) ?> vehículo(s)
                    </span>
                </div>
                <div class="flex flex-wrap gap-2 mt-2">
                    <?php foreach ($c['vehiculos'] as $v): ?>
                        <div class="text-xs bg-blue-50 border border-blue-200 text-blue-900 px-3 py-1.5 rounded-lg flex items-center gap-2">
                            <span><strong><?= e($v['placa']) ?></strong> · <?= e($v['marca']) ?> <?= e($v['modelo']) ?> (<?= (int) $v['anio'] ?>)</span>
                            <a href="/admin/vehiculos/<?= (int) $v['id'] ?>/historial" class="text-blue-700 underline font-semibold">
                                Ver historial
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>