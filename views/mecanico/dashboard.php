<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="text-2xl font-bold text-slate-900 mb-2">Mis Órdenes Asignadas</h1>
<p class="text-sm text-slate-500 mb-6">Solo se muestran los vehículos asignados a tu cuenta.</p>

<?php if (empty($ordenes)): ?>
    <div class="bg-white p-8 rounded-xl shadow text-center text-slate-500">
        No tienes órdenes asignadas por el momento.
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php foreach ($ordenes as $o): ?>
            <div class="bg-white p-5 rounded-xl shadow border border-slate-200 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="font-mono font-bold text-blue-700"><?= e($o['folio']) ?></span>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-800">
                            <?= e($o['estado']) ?>
                        </span>
                    </div>
                    <h2 class="font-bold text-lg text-slate-900">
                        <?= e($o['marca']) ?> <?= e($o['modelo']) ?> (<?= (int) $o['anio'] ?>)
                    </h2>
                    <p class="text-sm text-slate-600">
                        Placa: <strong><?= e($o['placa']) ?></strong> · Cliente: <?= e($o['cliente_nombre']) ?>
                    </p>
                    <p class="text-sm text-slate-700 mt-2 bg-slate-50 p-2.5 rounded-lg border">
                        <strong>Falla:</strong> <?= e($o['falla_reportada']) ?>
                    </p>
                </div>
                <div class="flex items-center justify-between pt-2 border-t">
                    <span class="font-bold text-slate-900">$<?= number_format((float) $o['total'], 2) ?></span>
                    <a href="/ordenes/<?= (int) $o['id'] ?>"
                       class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg text-sm">
                        Abrir orden →
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>