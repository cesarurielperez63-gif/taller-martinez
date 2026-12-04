<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php
$r = $metricas['resumen'];
$estados = ['Recibido', 'En diagnóstico', 'Esperando aprobación', 'En reparación', 'Pausada', 'Listo', 'Entregado'];
?>

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard · Taller Martínez</h1>
        <p class="text-sm text-slate-500">Resumen operativo y financiero en tiempo real</p>
    </div>
    <a href="/admin/ordenes/crear" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2.5 rounded-lg text-sm">
        + Nueva Orden de Servicio
    </a>
</div>

<!-- Tarjetas KPI principales -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-5 rounded-xl shadow border border-slate-200">
        <p class="text-xs font-semibold uppercase text-slate-500">Ingresos del mes (Entregadas)</p>
        <p class="text-2xl font-extrabold text-emerald-700 mt-1">$<?= number_format((float) $r['ingresos_mes'], 2) ?></p>
        <p class="text-xs text-slate-400 mt-1">Acumulado histórico: $<?= number_format((float) $r['ingresos_totales'], 2) ?></p>
    </div>
    <div class="bg-white p-5 rounded-xl shadow border border-slate-200">
        <p class="text-xs font-semibold uppercase text-slate-500">Órdenes activas en taller</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1"><?= (int) $r['ordenes_activas'] ?></p>
        <p class="text-xs text-slate-400 mt-1">Por cobrar en curso: $<?= number_format((float) $r['monto_en_proceso'], 2) ?></p>
    </div>
    <div class="bg-white p-5 rounded-xl shadow border border-amber-200">
        <p class="text-xs font-semibold uppercase text-amber-700">Esperando aprobación</p>
        <p class="text-2xl font-extrabold text-amber-600 mt-1"><?= (int) $r['esperando_aprobacion'] ?></p>
        <a href="/admin/ordenes?estado=Esperando+aprobaci%C3%B3n" class="text-xs text-blue-600 hover:underline mt-1 inline-block">Ver pendientes →</a>
    </div>
    <div class="bg-white p-5 rounded-xl shadow border border-blue-200">
        <p class="text-xs font-semibold uppercase text-blue-700">Listos para entrega</p>
        <p class="text-2xl font-extrabold text-blue-600 mt-1"><?= (int) $r['listas_entrega'] ?></p>
        <a href="/admin/ordenes?estado=Listo" class="text-xs text-blue-600 hover:underline mt-1 inline-block">Ver vehículos listos →</a>
    </div>
</div>

<!-- Distribución por estado y carga de mecánicos -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white p-5 rounded-xl shadow border border-slate-200">
        <h2 class="font-bold text-lg mb-4">Órdenes por estado</h2>
        <div class="space-y-2.5">
            <?php foreach ($estados as $est):
                $cant = $metricas['por_estado'][$est] ?? 0;
                $pct = ($r['total_ordenes'] > 0) ? round(($cant / $r['total_ordenes']) * 100) : 0;
            ?>
                <a href="/admin/ordenes?estado=<?= urlencode($est) ?>" class="block group">
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="group-hover:text-blue-600"><?= e($est) ?></span>
                        <span><?= $cant ?></span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5">
                        <div class="bg-blue-600 h-2.5 rounded-full" style="width: <?= $pct ?>%"></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="bg-white p-5 rounded-xl shadow border border-slate-200">
        <h2 class="font-bold text-lg mb-4">Carga de trabajo por mecánico</h2>
        <?php if (empty($metricas['carga_mecanicos'])): ?>
            <p class="text-sm text-slate-400">No hay mecánicos activos registrados.</p>
        <?php else: ?>
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b text-slate-600">
                    <tr>
                        <th class="py-2 px-3">Mecánico</th>
                        <th class="py-2 px-3 text-center">Activas</th>
                        <th class="py-2 px-3 text-center">Entregadas</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($metricas['carga_mecanicos'] as $cm): ?>
                        <tr>
                            <td class="py-2.5 px-3 font-medium"><?= e($cm['nombre']) ?></td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                    <?= (int) $cm['activas'] ?>
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-center text-slate-600"><?= (int) $cm['entregadas'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<!-- Últimas 5 órdenes -->
<div class="bg-white p-5 rounded-xl shadow border border-slate-200 overflow-x-auto">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-bold text-lg">Órdenes recientes</h2>
        <a href="/admin/ordenes" class="text-sm text-blue-600 hover:underline font-medium">Ver todas →</a>
    </div>
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b text-slate-600">
            <tr>
                <th class="py-2 px-3">Folio</th>
                <th class="py-2 px-3">Vehículo / Cliente</th>
                <th class="py-2 px-3">Mecánico</th>
                <th class="py-2 px-3">Estado</th>
                <th class="py-2 px-3 text-right">Total</th>
                <th class="py-2 px-3 text-right">Detalle</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            <?php if (empty($metricas['recientes'])): ?>
                <tr><td colspan="6" class="py-5 text-center text-slate-400">Aún no hay órdenes creadas.</td></tr>
            <?php endif; ?>
            <?php foreach ($metricas['recientes'] as $o): ?>
                <tr>
                    <td class="py-2.5 px-3 font-mono font-bold text-blue-700"><?= e($o['folio']) ?></td>
                    <td class="py-2.5 px-3">
                        <div class="font-semibold"><?= e($o['placa']) ?> · <?= e($o['marca']) ?> <?= e($o['modelo']) ?></div>
                        <div class="text-xs text-slate-500"><?= e($o['cliente_nombre']) ?></div>
                    </td>
                    <td class="py-2.5 px-3"><?= e($o['mecanico_nombre']) ?></td>
                    <td class="py-2.5 px-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100"><?= e($o['estado']) ?></span>
                    </td>
                    <td class="py-2.5 px-3 text-right font-semibold">$<?= number_format((float) $o['total'], 2) ?></td>
                    <td class="py-2.5 px-3 text-right">
                        <a href="/ordenes/<?= (int) $o['id'] ?>" class="text-blue-600 hover:underline font-semibold">Abrir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>