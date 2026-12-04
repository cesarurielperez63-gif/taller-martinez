<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php
$etapas = ['Recibido', 'En diagnóstico', 'Esperando aprobación', 'En reparación', 'Listo', 'Entregado'];
$indiceActual = array_search($orden['estado'], $etapas, true);
?>

<div class="mb-4">
    <a href="/cliente" class="text-sm text-slate-600 hover:underline">← Volver a mis vehículos y órdenes</a>
</div>

<div class="bg-white p-5 rounded-xl shadow border border-slate-200 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div>
            <span class="font-mono text-sm font-bold text-blue-700"><?= e($orden['folio']) ?></span>
            <h1 class="text-2xl font-bold text-slate-900">
                <?= e($orden['marca']) ?> <?= e($orden['modelo']) ?> (<?= (int) $orden['anio'] ?>) · <?= e($orden['placa']) ?>
            </h1>
            <p class="text-xs text-slate-500">Mecánico: <?= e($orden['mecanico_nombre']) ?> · Kilometraje: <?= number_format((int) $orden['kilometraje']) ?> km</p>
        </div>
        <span class="px-4 py-2 rounded-full text-sm font-bold <?= $orden['estado'] === 'Pausada' ? 'bg-amber-100 text-amber-900' : 'bg-blue-100 text-blue-900' ?>">
            <?= e($orden['estado']) ?>
        </span>
    </div>

    <!-- Barra de progreso de etapas -->
    <div class="grid grid-cols-2 sm:grid-cols-6 gap-2 text-center text-xs">
        <?php foreach ($etapas as $idx => $et):
            $completada = ($indiceActual !== false && $idx <= $indiceActual);
        ?>
            <div class="p-2 rounded-lg font-semibold border <?= $completada ? 'bg-emerald-600 text-white border-emerald-700' : 'bg-slate-50 text-slate-400 border-slate-200' ?>">
                <?= e($et) ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- HU7: Bloque de decisión de presupuesto -->
<?php if ($orden['estado'] === 'Esperando aprobación'): ?>
    <div class="bg-amber-50 border-2 border-amber-400 rounded-xl p-5 mb-6">
        <h2 class="font-bold text-lg text-amber-950 mb-1">Tu aprobación es necesaria para continuar</h2>
        <p class="text-sm text-amber-900 mb-4">
            Revisa el diagnóstico y el presupuesto desglosado abajo por <strong>$<?= number_format((float) $orden['total'], 2) ?> MXN</strong>.
        </p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <form method="POST" action="/cliente/ordenes/<?= (int) $orden['id'] ?>/aprobar" class="bg-white p-4 rounded-lg border border-emerald-200 flex flex-col justify-between">
                <?= csrf_field() ?>
                <p class="text-sm text-slate-700 mb-3">Si estás de acuerdo con los trabajos y el monto total, autoriza al taller para iniciar la reparación.</p>
                <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-lg text-sm">
                    ✓ Aprobar presupuesto ($<?= number_format((float) $orden['total'], 2) ?>)
                </button>
            </form>

            <form method="POST" action="/cliente/ordenes/<?= (int) $orden['id'] ?>/rechazar" class="bg-white p-4 rounded-lg border border-red-200 space-y-2">
                <?= csrf_field() ?>
                <label class="block text-xs font-semibold text-slate-700">¿Deseas rechazar o pedir un ajuste? Indica el motivo *</label>
                <input type="text" name="motivo_rechazo" required placeholder="Ej. Prefiero posponer el cambio de balatas..."
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <button class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 rounded-lg text-sm">
                    ✕ Rechazar y pausar orden
                </button>
            </form>
        </div>
    </div>
<?php elseif ($orden['decision_cliente'] !== 'pendiente'): ?>
    <div class="mb-6 p-4 rounded-xl text-sm border <?= $orden['decision_cliente'] === 'aprobado' ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-amber-50 border-amber-200 text-amber-900' ?>">
        <strong>Decisión registrada (<?= e($orden['fecha_decision']) ?>):</strong>
        Presupuesto <?= e($orden['decision_cliente']) ?>.
        <?php if (!empty($orden['motivo_rechazo'])): ?>
            Motivo: <em><?= e($orden['motivo_rechazo']) ?></em>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white p-5 rounded-xl shadow border border-slate-200">
            <h2 class="font-bold text-lg mb-2">Falla reportada</h2>
            <p class="text-sm text-slate-700 whitespace-pre-line"><?= e($orden['falla_reportada']) ?></p>

            <hr class="my-4">

            <h2 class="font-bold text-lg mb-2">Diagnóstico del taller</h2>
            <p class="text-sm text-slate-700 whitespace-pre-line">
                <?= $orden['diagnostico'] ? e($orden['diagnostico']) : 'El mecánico aún está revisando tu vehículo.' ?>
            </p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow border border-slate-200 overflow-x-auto">
            <h2 class="font-bold text-lg mb-3">Desglose de servicios y refacciones</h2>
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b text-slate-600">
                    <tr>
                        <th class="py-2 px-2">Concepto</th>
                        <th class="py-2 px-2 text-center">Cant.</th>
                        <th class="py-2 px-2 text-right">P. Unit.</th>
                        <th class="py-2 px-2 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (empty($orden['detalles'])): ?>
                        <tr><td colspan="4" class="py-4 text-center text-slate-400">Aún no se han cargado conceptos al presupuesto.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($orden['detalles'] as $d): ?>
                        <tr>
                            <td class="py-2.5 px-2">
                                <span class="text-xs uppercase font-semibold text-slate-500">[<?= e($d['tipo']) ?>]</span>
                                <?= e($d['concepto_nombre']) ?>
                            </td>
                            <td class="py-2.5 px-2 text-center"><?= (int) $d['cantidad'] ?></td>
                            <td class="py-2.5 px-2 text-right">$<?= number_format((float) $d['precio_unitario'], 2) ?></td>
                            <td class="py-2.5 px-2 text-right font-semibold">$<?= number_format((float) $d['subtotal'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="border-t-2 font-bold text-base">
                        <td colspan="3" class="py-3 px-2 text-right">Total:</td>
                        <td class="py-3 px-2 text-right text-emerald-700">$<?= number_format((float) $orden['total'], 2) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <?php if (!empty($orden['fotos'])): ?>
            <div class="bg-white p-5 rounded-xl shadow border border-slate-200">
                <h2 class="font-bold text-lg mb-3">Fotos de recepción</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <?php foreach ($orden['fotos'] as $f): ?>
                        <a href="<?= e($f['ruta_archivo']) ?>" target="_blank" class="block overflow-hidden rounded-lg border">
                            <img src="<?= e($f['ruta_archivo']) ?>" alt="Foto vehículo" class="w-full h-36 object-cover">
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-white p-5 rounded-xl shadow border border-slate-200 h-fit">
        <h2 class="font-bold text-lg mb-3">Historial de avances</h2>
        <ol class="space-y-3 border-l-2 border-slate-200 pl-4">
            <?php foreach ($orden['bitacora'] as $b): ?>
                <li class="text-xs">
                    <div class="font-bold text-slate-900"><?= e($b['estado_nuevo']) ?></div>
                    <div class="text-slate-600"><?= e($b['nota']) ?></div>
                    <div class="text-slate-400 mt-0.5"><?= e($b['fecha']) ?></div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>