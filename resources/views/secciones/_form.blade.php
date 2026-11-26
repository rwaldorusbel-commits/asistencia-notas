@csrf

@if ($errors->has('general'))
    <p class="text-sm text-red-600">{{ $errors->first('general') }}</p>
@endif

<div>
    <label for="periodo_id" class="block font-medium text-sm text-gray-700">Periodo</label>
    <select name="periodo_id" id="periodo_id" required
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="">-- Selecciona --</option>
        @foreach ($periodos as $p)
            <option value="{{ $p->id }}"
                @selected(old('periodo_id', $seccion->periodo_id ?? '') == $p->id)>
                {{ $p->nombre ?? $p->anio }}
            </option>
        @endforeach
    </select>
    @error('periodo_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="grado_id" class="block font-medium text-sm text-gray-700">Grado</label>
    <select name="grado_id" id="grado_id" required
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="">-- Selecciona --</option>
        @foreach ($grados as $g)
            <option value="{{ $g->id }}"
                @selected(old('grado_id', $seccion->grado_id ?? '') == $g->id)>
                {{ $g->nombre }}
            </option>
        @endforeach
    </select>
    @error('grado_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="nombre" class="block font-medium text-sm text-gray-700">Nombre (ej. A, B)</label>
    <input type="text" name="nombre" id="nombre" required maxlength="20"
           value="{{ old('nombre', $seccion->nombre ?? '') }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    @error('nombre') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="capacidad" class="block font-medium text-sm text-gray-700">Capacidad</label>
    <input type="number" name="capacidad" id="capacidad" required min="1" max="100"
           value="{{ old('capacidad', $seccion->capacidad ?? 30) }}"
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    @error('capacidad') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="flex items-center gap-2">
    <input type="checkbox" name="activo" id="activo" value="1"
           class="rounded border-gray-300"
           @checked(old('activo', $seccion->activo ?? true))>
    <label for="activo" class="text-sm text-gray-700">Activo</label>
</div>

<div class="flex items-center gap-4">
    <button type="submit"
            class="px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-gray-700">
        Guardar
    </button>
    <a href="{{ route('secciones.index') }}" class="text-sm text-gray-600 underline">Cancelar</a>
</div>
