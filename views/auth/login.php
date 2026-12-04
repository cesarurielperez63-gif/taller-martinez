<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="min-h-[82vh] flex items-center justify-center py-6">
    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl shadow-slate-300/60 overflow-hidden border border-slate-200/80 grid grid-cols-1 md:grid-cols-12">

        <!-- Panel izquierdo: Identidad visual oscura con tu logo integrado -->
        <div class="md:col-span-5 relative bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 text-white p-8 flex flex-col justify-between overflow-hidden">
            <!-- Luces ambientales decorativas -->
            <div class="pointer-events-none absolute -top-20 -left-20 w-64 h-64 rounded-full bg-blue-600/25 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-16 w-64 h-64 rounded-full bg-indigo-500/20 blur-3xl"></div>

            <!-- Etiqueta superior -->
            <div class="relative z-10 flex items-center gap-2">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-medium text-blue-200 backdrop-blur-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Servicio Automotriz
                </span>
            </div>

            <!-- Tu logo convertido a blanco puro sin fondo gris -->
            <div class="relative z-10 my-8 flex flex-col items-center text-center">
                <img src="/img/taller-login.jpg"
                     alt="Taller Martínez"
                     class="w-full max-w-[260px] object-contain brightness-105 contrast-150 invert mix-blend-screen select-none">
                <p class="text-xs sm:text-sm text-slate-300 mt-4 max-w-[240px] leading-relaxed">
                    Gestión integral de diagnósticos, presupuestos y reparaciones en tiempo real.
                </p>
            </div>

            <!-- Indicadores inferiores -->
            <div class="relative z-10 pt-5 border-t border-white/10 space-y-2.5 text-xs text-slate-300">
                <div class="flex items-center gap-2.5">
                    <span class="w-5 h-5 rounded-md bg-blue-500/20 text-blue-300 flex items-center justify-center font-bold">✓</span>
                    <span>Seguimiento por etapas y bitácora</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="w-5 h-5 rounded-md bg-blue-500/20 text-blue-300 flex items-center justify-center font-bold">✓</span>
                    <span>Aprobación de presupuestos en línea</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="w-5 h-5 rounded-md bg-blue-500/20 text-blue-300 flex items-center justify-center font-bold">✓</span>
                    <span>Historial completo por vehículo</span>
                </div>
            </div>
        </div>

        <!-- Panel derecho: Formulario limpio -->
        <div class="md:col-span-7 p-8 sm:p-12 flex flex-col justify-center bg-white">
            <div class="mb-8">
                <p class="text-xs font-bold uppercase tracking-widest text-blue-600 mb-1">Portal de acceso</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Iniciar sesión</h1>
                <p class="text-sm text-slate-500 mt-1.5">
                    Ingresa tus credenciales para acceder a tu panel de administrador, mecánico o cliente.
                </p>
            </div>

            <form method="POST" action="/login" class="space-y-5">
                <?= csrf_field() ?>

                <!-- Correo -->
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                        Correo electrónico
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                            </svg>
                        </span>
                        <input id="email" type="email" name="email" required autofocus
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-11 pr-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/15 transition"
                               placeholder="usuario@tallermartinez.lat">
                    </div>
                </div>

                <!-- Contraseña con botón para mostrar/ocultar -->
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                        Contraseña
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                            </svg>
                        </span>
                        <input id="password" type="password" name="password" required
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-11 pr-11 py-3 text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/15 transition"
                               placeholder="••••••••">
                        <button type="button" id="togglePassword"
                                aria-label="Mostrar u ocultar contraseña"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition">
                            <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Botón principal -->
                <button type="submit"
                        class="w-full mt-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 active:scale-[0.99] text-white font-semibold py-3.5 px-4 rounded-xl shadow-lg shadow-blue-600/25 transition flex items-center justify-center gap-2 text-sm">
                    <span>Entrar al sistema</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </button>
            </form>

            <div class="mt-8 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                <span>Conexión segura HTTPS</span>
                <span>tallermartinez.lat</span>
            </div>
        </div>

    </div>
</div>

<script>
document.getElementById('togglePassword')?.addEventListener('click', function () {
    const input = document.getElementById('password');
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    this.classList.toggle('text-blue-600', isHidden);
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>