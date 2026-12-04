<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php
$marcasPopulares = [
    'Nissan', 'Chevrolet', 'Volkswagen', 'Toyota', 'Honda', 'Kia', 'Hyundai',
    'Mazda', 'Ford', 'Suzuki', 'Mitsubishi', 'Dodge', 'Jeep', 'Ram',
    'Renault', 'Peugeot', 'Seat', 'Audi', 'BMW', 'Mercedes-Benz', 'Subaru', 'Fiat', 'GMC'
];
?>

<h1 class="text-2xl font-bold mb-6">Clientes y Vehículos</h1>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Formulario 1: Cliente nuevo + primer vehículo -->
    <div class="bg-white p-5 rounded-xl shadow border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-lg">Registrar nuevo cliente y vehículo</h2>
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                API NHTSA vPIC
            </span>
        </div>

        <form method="POST" action="/admin/clientes/crear" data-vehiculo-form class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <?= csrf_field() ?>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nombre del cliente</label>
                <input type="text" name="nombre" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Teléfono</label>
                <input type="text" name="telefono" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Correo (para portal cliente)</label>
                <input type="email" name="email" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Contraseña de acceso (mín. 6)</label>
                <input type="password" name="password" minlength="6" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>

            <hr class="sm:col-span-2 my-1">

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Placa (única)</label>
                <input type="text" name="placa" required placeholder="ABC-123-D" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm uppercase">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Año</label>
                <input type="number" name="anio" min="1950" max="<?= (int) date('Y') + 1 ?>" required placeholder="Ej. 2020"
                       class="input-anio w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Marca</label>
                <select name="marca" required class="select-marca w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white">
                    <option value="">-- Selecciona marca --</option>
                    <?php foreach ($marcasPopulares as $marca): ?>
                        <option value="<?= e($marca) ?>"><?= e($marca) ?></option>
                    <?php endforeach; ?>
                    <option value="__otra__">Otra marca (escribir)...</option>
                </select>
                <input type="text" placeholder="Escribe la marca"
                       class="input-marca-manual hidden mt-2 w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Modelo</label>
                <select name="modelo" required disabled class="select-modelo w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-slate-50">
                    <option value="">-- Elige una marca primero --</option>
                </select>
                <input type="text" placeholder="Escribe el modelo"
                       class="input-modelo-manual hidden mt-2 w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <p class="api-status text-[11px] text-slate-500 mt-1"></p>
            </div>

            <button class="sm:col-span-2 mt-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm">
                Guardar cliente y vehículo
            </button>
        </form>
    </div>

    <!-- Formulario 2: Agregar otro vehículo a cliente existente -->
    <div class="bg-white p-5 rounded-xl shadow border border-slate-200 h-fit">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-lg">Agregar vehículo a cliente existente</h2>
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                API NHTSA vPIC
            </span>
        </div>

        <form method="POST" action="/admin/vehiculos/crear" data-vehiculo-form class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <?= csrf_field() ?>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Seleccionar cliente</label>
                <select name="cliente_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white">
                    <option value="">-- Elige un cliente --</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= (int) $c['id'] ?>"><?= e($c['nombre']) ?> (<?= e($c['telefono']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Placa</label>
                <input type="text" name="placa" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm uppercase">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Año</label>
                <input type="number" name="anio" min="1950" max="<?= (int) date('Y') + 1 ?>" required placeholder="Ej. 2022"
                       class="input-anio w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Marca</label>
                <select name="marca" required class="select-marca w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white">
                    <option value="">-- Selecciona marca --</option>
                    <?php foreach ($marcasPopulares as $marca): ?>
                        <option value="<?= e($marca) ?>"><?= e($marca) ?></option>
                    <?php endforeach; ?>
                    <option value="__otra__">Otra marca (escribir)...</option>
                </select>
                <input type="text" placeholder="Escribe la marca"
                       class="input-marca-manual hidden mt-2 w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Modelo</label>
                <select name="modelo" required disabled class="select-modelo w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-slate-50">
                    <option value="">-- Elige una marca primero --</option>
                </select>
                <input type="text" placeholder="Escribe el modelo"
                       class="input-modelo-manual hidden mt-2 w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <p class="api-status text-[11px] text-slate-500 mt-1"></p>
            </div>

            <button class="sm:col-span-2 mt-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2.5 rounded-lg text-sm">
                Agregar vehículo
            </button>
        </form>
    </div>
</div>

<!-- Listado de clientes y sus vehículos -->
<div class="bg-white p-5 rounded-xl shadow border border-slate-200">
    <h2 class="font-bold text-lg mb-4">Directorio registrado</h2>
    <div class="space-y-4">
        <?php foreach ($clientes as $c): ?>
            <div class="border border-slate-200 rounded-lg p-4">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-2">
                    <div>
                        <h3 class="font-bold text-slate-900"><?= e($c['nombre']) ?></h3>
                        <p class="text-xs text-slate-500">Tel: <?= e($c['telefono']) ?> · Correo: <?= e($c['email'] ?? 'Sin cuenta') ?></p>
                    </div>
                    <span class="text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded-full font-medium">
                        <?= count($c['vehiculos']) ?> vehículo(s)
                    </span>
                </div>
                <div class="flex flex-wrap gap-2 mt-2">
                    <?php foreach ($c['vehiculos'] as $v): ?>
                        <div class="text-xs bg-blue-50 border border-blue-200 text-blue-900 px-3 py-1.5 rounded-lg flex items-center gap-2">
                            <span><strong><?= e($v['placa']) ?></strong> · <?= e($v['marca']) ?> <?= e($v['modelo']) ?> (<?= (int) $v['anio'] ?>)</span>
                            <a href="/admin/vehiculos/<?= (int) $v['id'] ?>/historial" class="text-blue-700 underline font-semibold">
                                Ver historial
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
// Integración con NHTSA vPIC API (modelos reales por marca y año)
document.querySelectorAll('[data-vehiculo-form]').forEach((form) => {
    const selectMarca = form.querySelector('.select-marca');
    const inputMarcaManual = form.querySelector('.input-marca-manual');
    const selectModelo = form.querySelector('.select-modelo');
    const inputModeloManual = form.querySelector('.input-modelo-manual');
    const inputAnio = form.querySelector('.input-anio');
    const apiStatus = form.querySelector('.api-status');

    function activarModeloManual(mensaje = '') {
        selectModelo.removeAttribute('name');
        selectModelo.required = false;
        inputModeloManual.setAttribute('name', 'modelo');
        inputModeloManual.required = true;
        inputModeloManual.classList.remove('hidden');
        if (mensaje) apiStatus.textContent = mensaje;
    }

    function activarModeloSelect() {
        inputModeloManual.removeAttribute('name');
        inputModeloManual.required = false;
        inputModeloManual.classList.add('hidden');
        inputModeloManual.value = '';
        selectModelo.setAttribute('name', 'modelo');
        selectModelo.required = true;
    }

    async function cargarModelos() {
        const marca = selectMarca.value;

        // Si el usuario eligió capturar la marca manualmente
        if (marca === '__otra__') {
            selectMarca.removeAttribute('name');
            selectMarca.required = false;
            inputMarcaManual.setAttribute('name', 'marca');
            inputMarcaManual.required = true;
            inputMarcaManual.classList.remove('hidden');
            inputMarcaManual.focus();

            selectModelo.innerHTML = '<option value="__otro__">Captura manual</option>';
            selectModelo.disabled = true;
            activarModeloManual('Captura manual habilitada.');
            return;
        }

        // Restaurar select de marca
        inputMarcaManual.removeAttribute('name');
        inputMarcaManual.required = false;
        inputMarcaManual.classList.add('hidden');
        inputMarcaManual.value = '';
        selectMarca.setAttribute('name', 'marca');
        selectMarca.required = true;

        if (!marca) {
            activarModeloSelect();
            selectModelo.disabled = true;
            selectModelo.classList.add('bg-slate-50');
            selectModelo.innerHTML = '<option value="">-- Elige una marca primero --</option>';
            apiStatus.textContent = '';
            return;
        }

        activarModeloSelect();
        selectModelo.disabled = true;
        selectModelo.innerHTML = '<option value="">Cargando modelos...</option>';
        apiStatus.textContent = 'Consultando NHTSA vPIC API...';

        const anio = inputAnio.value.trim();
        const urlConAnio = (anio.length === 4)
            ? `https://vpic.nhtsa.dot.gov/api/vehicles/GetModelsForMakeYear/make/${encodeURIComponent(marca)}/modelyear/${encodeURIComponent(anio)}?format=json`
            : null;
        const urlGeneral = `https://vpic.nhtsa.dot.gov/api/vehicles/GetModelsForMake/${encodeURIComponent(marca)}?format=json`;

        try {
            let modelos = [];
            if (urlConAnio) {
                const resAnio = await fetch(urlConAnio);
                const dataAnio = await resAnio.json();
                modelos = (dataAnio.Results || []).map((r) => r.Model_Name).filter(Boolean);
            }
            if (modelos.length === 0) {
                const resGen = await fetch(urlGeneral);
                const dataGen = await resGen.json();
                modelos = (dataGen.Results || []).map((r) => r.Model_Name).filter(Boolean);
            }

            // Eliminar duplicados y ordenar alfabéticamente
            const unicos = [...new Set(modelos)].sort((a, b) => a.localeCompare(b));

            if (unicos.length === 0) {
                selectModelo.innerHTML = '<option value="__otro__">Otro modelo (escribir)...</option>';
                selectModelo.disabled = false;
                activarModeloManual('Sin coincidencias en NHTSA para esta marca; escríbelo manualmente.');
                return;
            }

            selectModelo.innerHTML = '<option value="">-- Selecciona un modelo --</option>';
            unicos.forEach((nombre) => {
                const opt = document.createElement('option');
                opt.value = nombre;
                opt.textContent = nombre;
                selectModelo.appendChild(opt);
            });

            const optOtro = document.createElement('option');
            optOtro.value = '__otro__';
            optOtro.textContent = 'Otro modelo (escribir manualmente)...';
            selectModelo.appendChild(optOtro);

            selectModelo.disabled = false;
            selectModelo.classList.remove('bg-slate-50');
            selectModelo.classList.add('bg-white');
            apiStatus.textContent = `✓ ${unicos.length} modelos cargados desde NHTSA vPIC API`;
        } catch (err) {
            selectModelo.innerHTML = '<option value="__otro__">Captura manual</option>';
            selectModelo.disabled = true;
            activarModeloManual('No se pudo conectar a NHTSA API; escribe el modelo manualmente.');
        }
    }

    selectMarca.addEventListener('change', cargarModelos);

    inputAnio.addEventListener('change', () => {
        if (selectMarca.value && selectMarca.value !== '__otra__') {
            cargarModelos();
        }
    });

    selectModelo.addEventListener('change', () => {
        if (selectModelo.value === '__otro__') {
            activarModeloManual('Escribe el modelo del vehículo.');
            inputModeloManual.focus();
        } else {
            activarModeloSelect();
        }
    });
});
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>