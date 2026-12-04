<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Nueva Orden de Servicio</h1>
        <a href="/admin/ordenes" class="text-sm text-slate-600 hover:underline">← Volver</a>
    </div>

    <div class="bg-white p-6 rounded-xl shadow border border-slate-200">
        <form method="POST" action="/admin/ordenes/crear" enctype="multipart/form-data" class="space-y-4">
            <?= csrf_field() ?>

            <div>
                <label class="block text-sm font-semibold mb-1">Vehículo registrado *</label>
                <select name="vehiculo_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2.5 bg-white">
                    <option value="">-- Selecciona un vehículo --</option>
                    <?php foreach ($vehiculos as $v): ?>
                        <option value="<?= (int) $v['id'] ?>">
                            <?= e($v['placa']) ?> · <?= e($v['marca']) ?> <?= e($v['modelo']) ?> (<?= (int) $v['anio'] ?>) — <?= e($v['cliente_nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="text-xs text-slate-500 mt-1">¿No aparece? <a href="/admin/clientes" class="text-blue-600 underline">Regístralo primero aquí</a>.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Mecánico activo asignado *</label>
                    <select name="mecanico_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2.5 bg-white">
                        <option value="">-- Selecciona un mecánico --</option>
                        <?php foreach ($mecanicos as $m): ?>
                            <option value="<?= (int) $m['id'] ?>"><?= e($m['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Kilometraje actual *</label>
                    <input type="number" name="kilometraje" min="0" required placeholder="Ej. 85400"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2.5">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Falla reportada por el cliente *</label>
                <textarea name="falla_reportada" rows="3" required
                          placeholder="Describe los síntomas o el servicio solicitado..."
                          class="w-full border border-slate-300 rounded-lg px-3 py-2"></textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Fotos del estado del vehículo (opcional, máx. 5)</label>
                <input type="file" name="fotos[]" multiple accept="image/jpeg,image/png"
                       class="w-full text-sm border border-slate-300 rounded-lg p-2 bg-slate-50">
                <p class="text-xs text-slate-500 mt-1">Solo JPG o PNG, máximo 2 MB cada imagen.</p>
            </div>

            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
                Crear Orden (Estado inicial: Recibido)
            </button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>