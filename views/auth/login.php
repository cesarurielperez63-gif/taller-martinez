<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto mt-6 sm:mt-12 bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-200 grid grid-cols-1 md:grid-cols-2">
    <!-- Lado izquierdo: Imagen del taller con degradado -->
    <div class="relative min-h-[220px] md:min-h-[480px] bg-slate-900 flex items-end">
        <img src="/img/taller-login.jpg"
             alt="Taller Martínez"
             class="absolute inset-0 w-full h-full object-cover opacity-80">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/40 to-transparent"></div>

        <div class="relative z-10 p-6 sm:p-8 text-white">
            <span class="inline-block px-3 py-1 rounded-full bg-blue-600/90 text-xs font-semibold tracking-wide mb-3">
                Servicio Automotriz
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                Taller Martínez
            </h2>
            <p class="text-sm text-slate-200 mt-2">
                Seguimiento en tiempo real de diagnósticos, presupuestos y reparaciones de tu vehículo.
            </p>
        </div>
    </div>

    <!-- Lado derecho: Formulario de inicio de sesión -->
    <div class="p-6 sm:p-10 flex flex-col justify-center">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Iniciar sesión</h1>
            <p class="text-sm text-slate-500 mt-1">Ingresa con tu cuenta de administrador, mecánico o cliente.</p>
        </div>

        <form method="POST" action="/login" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico</label>
                <input type="email" name="email" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="usuario@tallermartinez.lat">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Contraseña</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="••••••••">
            </div>
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition shadow-sm">
                Entrar al sistema
            </button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>