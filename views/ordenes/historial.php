<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php
$esCliente = ($_SESSION['user']['rol'] === 'cliente');
$totalInvertido = array_sum(array_map(fn($o) => (float) $o['total'], $ordenes));
?>

<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div>
        <a href="<?= e($urlVolver) ?>" class="text-sm text-slate-600 hover:underline">← Volver</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">
            Historial · <?= e($vehiculo['marca']) ?> <?= e($vehiculo['modelo']) ?> (<?= (int) $vehiculo['anio'] ?>)
        </h1>
        <p class="text-sm text-slate-500">
            Placa: <strong><?= e($vehiculo['placa']) ?></strong> · Propietario: <?= e($vehiculo['cliente_nombre']) ?>
        </p>
    </div>
    <div class="bg-white px-4 py-3 rounded-xl shadow border text-right">
        <div class="text-xs text-slate-500">Servicios en el rango: <strong><?= count($ordenes) ?></strong></div>
        <div class="text-lg font-extrabold text-emerald-700">$<?= number_format($totalInvertido, 2) ?></div>
    </div>
</div>

<!-- Filtro por rango de fechas -->
<form method="GET" action="<?= e($urlBase) ?>" class="bg-white p-4 rounded-xl shadow border border-slate-200 mb-6 flex flex-wrap items-end gap-3">
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Desde</label>
        <input type="date" name="fecha_inicio" value="<?= e($fechaInicio) ?>" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Hasta</label>
        <input type="date" name="fecha_fin" value="<?= e($fechaFin) ?>" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-sm">
        Filtrar
    </button>
    <?php if ($fechaInicio !== '' || $fechaFin !== ''): ?>
        <a href="<?= e($urlBase) ?>" class="bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold px-4 py-2 rounded-lg text-sm">
            Limpiar
        </a>
    <?php endif; ?>
</form>

<!-- Tabla de órdenes históricas -->
<div class="bg-white rounded-xl shadow border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b text-slate-600">
            <tr>
                <th class="py-3 px-4">Fecha</th>
                <th class="py-3 px-4">Folio</th>
                <th class="py-3 px-4">Km</th>
                <th class="py-3 px-4">Falla / Diagnóstico</th>
                <th class="py-3 px-4">Estado</th>
                <th class="py-3 px-4 text-right">Total</th>
                <th class="py-3 px-4 text-right">Detalle</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            <?php if (empty($ordenes)): ?>
                <tr><td colspan="7" class="py-6 text-center text-slate-400">No se encontraron servicios para este vehículo en el rango seleccionado.</td></tr>
            <?php endif; ?>
            <?php foreach ($ordenes as $o): ?>
                <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4 text-xs text-slate-600 whitespace-nowrap"><?= e(substr($o['creado_en'], 0, 10)) ?></td>
                    <td class="py-3 px-4 font-mono font-bold text-blue-700"><?= e($o['folio']) ?></td>
                    <td class="py-3 px-4"><?= number_format((int) $o['kilometraje']) ?></td>
                    <td class="py-3 px-4 max-w-xs">
                        <div class="font-medium text-slate-800 truncate"><?= e($o['falla_reportada']) ?></div>
                        <?php if (!empty($o['diagnostico'])): ?>
                            <div class="text-xs text-slate-500 truncate">Diag: <?= e($o['diagnostico']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="py-3 px-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100"><?= e($o['estado']) ?></span>
                    </td>
                    <td class="py-3 px-4 text-right font-semibold">$<?= number_format((float) $o['total'], 2) ?></td>
                    <td class="py-3 px-4 text-right">
                        <a href="<?= $esCliente ? '/cliente/ordenes/' . (int) $o['id'] : '/ordenes/' . (int) $o['id'] ?>"
                           class="text-blue-600 hover:underline font-semibold">
                            Ver
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>