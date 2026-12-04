<?php $titulo = 'Acceso Denegado'; require __DIR__ . '/../layouts/header.php'; ?>
<div class="max-w-lg mx-auto mt-12 bg-white rounded-xl shadow p-8 text-center">
    <p class="text-5xl font-extrabold text-red-600 mb-2">403</p>
    <h1 class="text-xl font-bold mb-2">Acceso denegado</h1>
    <p class="text-slate-600 text-sm mb-6">No tienes permisos para acceder a esta sección.</p>
    <a href="/" class="inline-block bg-slate-900 text-white px-5 py-2.5 rounded-lg text-sm font-medium">
        Volver a mi panel
    </a>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>