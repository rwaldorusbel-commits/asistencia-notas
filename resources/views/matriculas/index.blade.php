@extends('layouts.panel')
@section('titulo', 'Matrículas')

@section('contenido')
    <style>
        .filtros { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:16px; }
        .filtros select, .filtros button {
            padding:8px 12px; border:1px solid #dcdbe8; border-radius:8px;
            background:#fff; font-size:14px; color:#1c1b33;
        }
        .filtros button { background:#4c49b8; color:#fff; border-color:#4c49b8; cursor:pointer; }
        .acciones { display:flex; gap:10px; align-items:center; }
        .acciones a { color:#4c49b8; text-decoration:none; font-weight:500; }
        .acciones a:hover { text-decoration:underline; }
        .acciones button {
            background:#fbe7e7; color:#9b2c2c; border:0;
            padding:5px 12px; border-radius:8px; cursor:pointer; font-size:14px;
        }
    </style>

    <div class="encabezado">
        <h1>📝 Matrículas</h1>
        <a href="{{ route('matriculas.create') }}" class="btn">+ Nueva matrícula</a>
    </div>

    <div class="tarjeta">
        <form method="GET" class="filtros">
            <select name="periodo_id">
                <option value="">Todos los periodos</option>
                @foreach ($periodos as $p)
                    <option value="{{ $p->id }}" @selected(request('periodo_id') == $p->id)>{{ $p->nombre }}</option>
                @endforeach
            </select>
            <select name="seccion_id">
                <option value="">Todas las secciones</option>
                @foreach ($secciones as $s)
                    <option value="{{ $s->id }}" @selected(request('seccion_id') == $s->id)>
                        {{ $s->grado->nombre ?? '' }} {{ $s->nombre }}
                    </option>
                @endforeach
            </select>
            <button type="submit">Filtrar</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Periodo</th><th>Estudiante</th><th>Grado y sección</th>
                    <th>Fecha</th><th>Estado</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($matriculas as $m)
                    <tr>
                        <td>{{ $m->periodo->nombre ?? '-' }}</td>
                        <td>{{ $m->estudiante->apellidos ?? '' }}, {{ $m->estudiante->nombres ?? '' }}</td>
                        <td>{{ $m->seccion->grado->nombre ?? '' }} {{ $m->seccion->nombre ?? '-' }}</td>
                        <td>{{ $m->fecha_matricula->format('d/m/Y') }}</td>
                        <td>{{ ucfirst($m->estado) }}</td>
                        <td class="acciones">
                            <a href="{{ route('matriculas.edit', $m) }}">Editar</a>
                            <form method="POST" action="{{ route('matriculas.destroy', $m) }}"
                                  style="display:inline" onsubmit="return confirm('¿Eliminar esta matrícula?')">
                                @csrf @method('DELETE')
                                <button type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No hay matrículas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $matriculas->links() }}
    </div>
@endsection
