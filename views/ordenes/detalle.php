<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php $esEntregado = ($orden['estado'] === 'Entregado'); ?>

<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div>
        <span class="font-mono text-sm font-bold text-blue-700"><?= e($orden['folio']) ?></span>
        <h1 class="text-2xl font-bold text-slate-900">
            <?= e($orden['marca']) ?> <?= e($orden['modelo']) ?> (<?= (int) $orden['anio'] ?>) · <?= e($orden['placa']) ?>
        </h1>
        <p class="text-sm text-slate-500">
            Cliente: <strong><?= e($orden['cliente_nombre']) ?></strong> (<?= e($orden['cliente_telefono']) ?>) ·
            Mecánico: <strong><?= e($orden['mecanico_nombre']) ?></strong> ·
            Km: <?= number_format((int) $orden['kilometraje']) ?>
        </p>
    </div>
    <span class="px-4 py-2 rounded-full text-sm font-bold bg-blue-100 text-blue-900 border border-blue-200">
        Estado: <?= e($orden['estado']) ?>
    </span>
</div>

<?php if ($orden['estado'] === 'Pausada' && !empty($orden['motivo_rechazo'])): ?>
    <div class="mb-5 p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-sm">
        <strong>Presupuesto rechazado por el cliente:</strong> <?= e($orden['motivo_rechazo']) ?>.
        Ajusta los conceptos y vuelve a enviar a <em>Esperando aprobación</em>.
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Columna izquierda (2/3): Falla, Diagnóstico, Conceptos y Fotos -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white p-5 rounded-xl shadow border border-slate-200">
            <h2 class="font-bold text-lg mb-2">Falla reportada en recepción</h2>
            <p class="text-sm text-slate-700 whitespace-pre-line"><?= e($orden['falla_reportada']) ?></p>

            <hr class="my-4">

            <h2 class="font-bold text-lg mb-2">Diagnóstico técnico</h2>
            <form method="POST" action="/ordenes/<?= (int) $orden['id'] ?>/diagnostico" class="space-y-3">
                <?= csrf_field() ?>
                <textarea name="diagnostico" rows="3" <?= $esEntregado ? 'disabled' : '' ?>
                          placeholder="Escribe aquí el diagnóstico y observaciones del mecánico..."
                          class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"><?= e($orden['diagnostico']) ?></textarea>
                <?php if (!$esEntregado): ?>
                    <button class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                        Guardar diagnóstico
                    </button>
                <?php endif; ?>
            </form>
        </div>

        <!-- HU5: Servicios y Refacciones -->
        <div class="bg-white p-5 rounded-xl shadow border border-slate-200">
            <h2 class="font-bold text-lg mb-4">Servicios y Refacciones (Presupuesto)</h2>

            <?php if (!$esEntregado): ?>
                <form method="POST" action="/ordenes/<?= (int) $orden['id'] ?>/detalles/agregar" class="flex flex-wrap gap-2 mb-4">
                    <?= csrf_field() ?>
                    <select name="catalogo_id" required class="flex-1 min-w-[200px] border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white">
                        <option value="">-- Elegir servicio o refacción --</option>
                        <?php foreach ($catalogo as $c): ?>
                            <option value="<?= (int) $c['id'] ?>">
                                [<?= strtoupper(e($c['tipo'])) ?>] <?= e($c['nombre']) ?> — $<?= number_format((float) $c['precio_unitario'], 2) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" name="cantidad" value="1" min="1" required
                           class="w-24 border border-slate-300 rounded-lg px-3 py-2 text-sm" placeholder="Cant.">
                    <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-sm">
                        + Agregar
                    </button>
                </form>
            <?php endif; ?>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 border-b text-slate-600">
                        <tr>
                            <th class="py-2 px-2">Concepto</th>
                            <th class="py-2 px-2 text-center">Cant.</th>
                            <th class="py-2 px-2 text-right">P. Unit.</th>
                            <th class="py-2 px-2 text-right">Subtotal</th>
                            <?php if (!$esEntregado): ?><th class="py-2 px-2"></th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php if (empty($orden['detalles'])): ?>
                            <tr><td colspan="5" class="py-4 text-center text-slate-400">Sin conceptos agregados todavía.</td></tr>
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
                                <?php if (!$esEntregado): ?>
                                    <td class="py-2.5 px-2 text-right">
                                        <form method="POST" action="/ordenes/<?= (int) $orden['id'] ?>/detalles/eliminar">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="detalle_id" value="<?= (int) $d['id'] ?>">
                                            <button class="text-red-600 hover:underline text-xs">Quitar</button>
                                        </form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 font-bold text-base">
                            <td colspan="3" class="py-3 px-2 text-right">Total:</td>
                            <td class="py-3 px-2 text-right text-emerald-700">$<?= number_format((float) $orden['total'], 2) ?></td>
                            <?php if (!$esEntregado): ?><td></td><?php endif; ?>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Fotos de recepción (HU3) -->
        <div class="bg-white p-5 rounded-xl shadow border border-slate-200">
            <h2 class="font-bold text-lg mb-3">Fotos de recepción (<?= count($orden['fotos']) ?>/5)</h2>
            <?php if (empty($orden['fotos'])): ?>
                <p class="text-sm text-slate-400">No se adjuntaron fotos al recibir el vehículo.</p>
            <?php else: ?>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <?php foreach ($orden['fotos'] as $f): ?>
                        <a href="<?= e($f['ruta_archivo']) ?>" target="_blank" class="block overflow-hidden rounded-lg border">
                            <img src="<?= e($f['ruta_archivo']) ?>" alt="Foto del vehículo" class="w-full h-36 object-cover hover:opacity-90">
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Columna derecha (1/3): Control de Flujo de Estados y Bitácora -->
    <div class="space-y-6">
        <div class="bg-white p-5 rounded-xl shadow border border-slate-200">
            <h2 class="font-bold text-lg mb-3">Avance de etapa</h2>
            <?php if ($siguienteEstado): ?>
                <form method="POST" action="/ordenes/<?= (int) $orden['id'] ?>/estado" class="space-y-3">
                    <?= csrf_field() ?>
                    <input type="hidden" name="nuevo_estado" value="<?= e($siguienteEstado) ?>">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nota para la bitácora (opcional)</label>
                        <input type="text" name="nota" placeholder="Ej. Se revisaron frenos..."
                               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-lg text-sm">
                        Pasar a: <?= e($siguienteEstado) ?> →
                    </button>
                </form>
            <?php elseif ($orden['estado'] === 'Esperando aprobación'): ?>
                <div class="p-3 rounded-lg bg-blue-50 border border-blue-200 text-blue-900 text-sm">
                    Esta orden está esperando que el cliente apruebe o rechace el presupuesto desde su portal.
                </div>
            <?php else: ?>
                <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium">
                    Orden finalizada y entregada al cliente.
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-white p-5 rounded-xl shadow border border-slate-200">
            <h2 class="font-bold text-lg mb-3">Bitácora de cambios</h2>
            <ol class="space-y-3 border-l-2 border-slate-200 pl-4">
                <?php foreach ($orden['bitacora'] as $b): ?>
                    <li class="text-xs">
                        <div class="font-bold text-slate-900"><?= e($b['estado_nuevo']) ?></div>
                        <div class="text-slate-600"><?= e($b['nota']) ?></div>
                        <div class="text-slate-400 mt-0.5">
                            <?= e($b['fecha']) ?> · <?= e($b['usuario_nombre']) ?> (<?= e($b['usuario_rol']) ?>)
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>