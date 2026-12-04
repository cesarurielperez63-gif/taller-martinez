<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="text-2xl font-bold text-slate-900 mb-2">Mi Portal · Taller Martínez</h1>
<p class="text-sm text-slate-500 mb-6">Consulta el avance de tus vehículos, aprueba presupuestos y revisa tu historial.</p>

<!-- Mis vehículos registrados -->
<div class="mb-8">
    <h2 class="font-bold text-lg mb-3">Mis vehículos</h2>
    <?php if (empty($vehiculos)): ?>
        <div class="bg-white p-5 rounded-xl shadow text-sm text-slate-500">No tienes vehículos registrados todavía.</div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($vehiculos as $v): ?>
                <div class="bg-white p-4 rounded-xl shadow border border-slate-200 flex flex-col justify-between gap-3">
                    <div>
                        <span class="font-mono text-xs font-bold bg-slate-100 px-2 py-1 rounded"><?= e($v['placa']) ?></span>
                        <h3 class="font-bold text-base mt-2"><?= e($v['marca']) ?> <?= e($v['modelo']) ?> (<?= (int) $v['anio'] ?>)</h3>
                        <p class="text-xs text-slate-500"><?= (int) $v['total_ordenes'] ?> servicio(s) registrado(s)</p>
                    </div>
                    <a href="/cliente/vehiculos/<?= (int) $v['id'] ?>/historial"
                       class="text-sm font-semibold text-blue-600 hover:underline">
                        Ver historial por fechas →
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Mis órdenes de servicio -->
<div>
    <h2 class="font-bold text-lg mb-3">Mis órdenes de servicio</h2>
    <?php if (empty($ordenes)): ?>
        <div class="bg-white p-6 rounded-xl shadow text-center text-slate-500 text-sm">
            Aún no tienes órdenes de servicio registradas.
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php foreach ($ordenes as $o):
                $pendiente = ($o['estado'] === 'Esperando aprobación');
            ?>
                <div class="bg-white p-5 rounded-xl shadow border <?= $pendiente ? 'border-amber-400 ring-2 ring-amber-200' : 'border-slate-200' ?> flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="font-mono font-bold text-blue-700"><?= e($o['folio']) ?></span>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold <?= $pendiente ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-800' ?>">
                                <?= e($o['estado']) ?>
                            </span>
                        </div>
                        <h3 class="font-bold text-lg"><?= e($o['marca']) ?> <?= e($o['modelo']) ?> · <?= e($o['placa']) ?></h3>
                        <p class="text-xs text-slate-500">Mecánico asignado: <?= e($o['mecanico_nombre']) ?></p>
                        <?php if ($pendiente): ?>
                            <p class="mt-3 text-xs font-semibold text-amber-800 bg-amber-50 p-2.5 rounded-lg border border-amber-200">
                                Tu presupuesto está listo ($<?= number_format((float) $o['total'], 2) ?>). Ábrelo para aprobar o rechazar.
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t">
                        <span class="font-bold text-slate-900">$<?= number_format((float) $o['total'], 2) ?></span>
                        <a href="/cliente/ordenes/<?= (int) $o['id'] ?>"
                           class="px-4 py-2 rounded-lg text-sm font-semibold <?= $pendiente ? 'bg-amber-600 hover:bg-amber-700 text-white' : 'bg-slate-900 hover:bg-slate-800 text-white' ?>">
                            <?= $pendiente ? 'Revisar presupuesto →' : 'Ver detalle →' ?>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>