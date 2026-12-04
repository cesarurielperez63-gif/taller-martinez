<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="text-2xl font-bold mb-6">Catálogo de Servicios y Refacciones</h1>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-xl shadow border border-slate-200 h-fit">
        <h2 class="font-bold text-lg mb-4">Agregar concepto</h2>
        <form method="POST" action="/admin/catalogo/crear" class="space-y-3">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium mb-1">Tipo</label>
                <select name="tipo" required class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
                    <option value="servicio">Servicio (mano de obra)</option>
                    <option value="refaccion">Refacción</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nombre</label>
                <input type="text" name="nombre" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Precio unitario ($ MXN)</label>
                <input type="number" name="precio_unitario" step="0.01" min="0.01" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg">
                Agregar al catálogo
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-5 rounded-xl shadow border border-slate-200 overflow-x-auto">
        <h2 class="font-bold text-lg mb-4">Precios vigentes (solo administrador puede modificar)</h2>
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 border-b">
                <tr>
                    <th class="py-2 px-2">Tipo</th>
                    <th class="py-2 px-2">Concepto y Precio ($ MXN)</th>
                    <th class="py-2 px-2 text-right">Estado</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($items as $it): ?>
                <tr>
                    <td class="py-3 px-2 capitalize">
                        <span class="px-2 py-1 rounded text-xs font-semibold <?= $it['tipo'] === 'servicio' ? 'bg-indigo-100 text-indigo-800' : 'bg-orange-100 text-orange-800' ?>">
                            <?= e($it['tipo']) ?>
                        </span>
                    </td>
                    <td class="py-3 px-2">
                        <form method="POST" action="/admin/catalogo/editar" class="flex flex-wrap items-center gap-2">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $it['id'] ?>">
                            <input type="text" name="nombre" value="<?= e($it['nombre']) ?>" required class="border border-slate-300 rounded px-2 py-1 text-sm flex-1 min-w-[160px]">
                            <input type="number" name="precio_unitario" value="<?= number_format((float) $it['precio_unitario'], 2, '.', '') ?>" step="0.01" min="0.01" required class="border border-slate-300 rounded px-2 py-1 text-sm w-28">
                            <button class="bg-slate-800 hover:bg-slate-900 text-white px-3 py-1 rounded text-xs font-semibold">
                                Guardar
                            </button>
                        </form>
                    </td>
                    <td class="py-3 px-2 text-right">
                        <form method="POST" action="/admin/catalogo/toggle">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $it['id'] ?>">
                            <button class="px-2.5 py-1 rounded text-xs font-semibold <?= $it['activo'] ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' ?>">
                                <?= $it['activo'] ? 'Activo' : 'Inactivo' ?>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>