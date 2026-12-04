<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="text-2xl font-bold mb-6">Gestión de Mecánicos</h1>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-xl shadow border border-slate-200 h-fit">
        <h2 class="font-bold text-lg mb-4">Nuevo mecánico</h2>
        <form method="POST" action="/admin/mecanicos/crear" class="space-y-3">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium mb-1">Nombre completo</label>
                <input type="text" name="nombre" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Correo electrónico</label>
                <input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Contraseña (mín. 6 caracteres)</label>
                <input type="password" name="password" minlength="6" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg">
                Crear mecánico
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-5 rounded-xl shadow border border-slate-200 overflow-x-auto">
        <h2 class="font-bold text-lg mb-4">Mecánicos registrados</h2>
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 border-b">
                <tr>
                    <th class="py-2 px-3">Nombre</th>
                    <th class="py-2 px-3">Correo</th>
                    <th class="py-2 px-3">Estado</th>
                    <th class="py-2 px-3 text-right">Acción</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($mecanicos as $m): ?>
                <tr>
                    <td class="py-3 px-3 font-medium"><?= e($m['nombre']) ?></td>
                    <td class="py-3 px-3 text-slate-600"><?= e($m['email']) ?></td>
                    <td class="py-3 px-3">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold <?= $m['activo'] ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' ?>">
                            <?= $m['activo'] ? 'Activo' : 'Desactivado' ?>
                        </span>
                    </td>
                    <td class="py-3 px-3 text-right">
                        <form method="POST" action="/admin/mecanicos/toggle">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                            <button class="px-3 py-1.5 rounded text-xs font-semibold <?= $m['activo'] ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-emerald-600 text-white hover:bg-emerald-700' ?>">
                                <?= $m['activo'] ? 'Desactivar' : 'Reactivar' ?>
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