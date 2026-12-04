<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="max-w-md mx-auto mt-10 bg-white rounded-xl shadow-md p-6 sm:p-8">
    <div class="text-center mb-6">
        <div class="text-4xl mb-2">🔧</div>
        <h1 class="text-2xl font-bold text-slate-900">Taller Martínez</h1>
        <p class="text-sm text-slate-500">Sistema de Órdenes de Servicio</p>
    </div>

    <form method="POST" action="/login" class="space-y-4">
        <?= csrf_field() ?>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico</label>
            <input type="email" name="email" required autofocus
                   class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="usuario@tallermartinez.lat">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Contraseña</label>
            <input type="password" name="password" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="••••••••">
        </div>
        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition">
            Iniciar sesión
        </button>
    </form>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>