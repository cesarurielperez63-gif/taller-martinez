<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php
$estados = ['Recibido', 'En diagnóstico', 'Esperando aprobación', 'En reparación', 'Pausada', 'Listo', 'Entregado'];
?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <h1 class="text-2xl font-bold">Órdenes de Servicio</h1>
    <a href="/admin/ordenes/crear" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2.5 rounded-lg text-sm">
        + Nueva Orden
    </a>
</div>

<div class="flex flex-wrap gap-2 mb-5">
    <a href="/admin/ordenes" class="px-3 py-1.5 rounded-full text-xs font-semibold <?= $estadoFiltro === '' ? 'bg-slate-900 text-white' : 'bg-white border text-slate-700' ?>">
        Todas
    </a>
    <?php foreach ($estados as $est): ?>
        <a href="/admin/ordenes?estado=<?= urlencode($est) ?>"
           class="px-3 py-1.5 rounded-full text-xs font-semibold <?= $estadoFiltro === $est ? 'bg-blue-600 text-white' : 'bg-white border text-slate-700' ?>">
            <?= e($est) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="bg-white rounded-xl shadow border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b text-slate-600">
            <tr>
                <th class="py-3 px-4">Folio</th>
                <th class="py-3 px-4">Vehículo / Cliente</th>
                <th class="py-3 px-4">Mecánico</th>
                <th class="py-3 px-4">Estado</th>
                <th class="py-3 px-4 text-right">Total</th>
                <th class="py-3 px-4 text-right">Acción</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            <?php if (empty($ordenes)): ?>
                <tr><td colspan="6" class="py-6 text-center text-slate-500">No hay órdenes registradas con este filtro.</td></tr>
            <?php endif; ?>
            <?php foreach ($ordenes as $o): ?>
            <tr class="hover:bg-slate-50">
                <td class="py-3 px-4 font-mono font-bold text-blue-700"><?= e($o['folio']) ?></td>
                <td class="py-3 px-4">
                    <div class="font-semibold"><?= e($o['placa']) ?> · <?= e($o['marca']) ?> <?= e($o['modelo']) ?></div>
                    <div class="text-xs text-slate-500"><?= e($o['cliente_nombre']) ?></div>
                </td>
                <td class="py-3 px-4"><?= e($o['mecanico_nombre']) ?></td>
                <td class="py-3 px-4">
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-800">
                        <?= e($o['estado']) ?>
                    </span>
                </td>
                <td class="py-3 px-4 text-right font-semibold">$<?= number_format((float) $o['total'], 2) ?></td>
                <td class="py-3 px-4 text-right">
                    <a href="/ordenes/<?= (int) $o['id'] ?>" class="text-blue-600 hover:underline font-semibold">
                        Ver / Gestionar
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>