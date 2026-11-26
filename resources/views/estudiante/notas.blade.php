@extends('layouts.panel')
@section('titulo', 'Mis notas')

@section('contenido')
    <div class="encabezado">
        <h1>📝 Mis notas</h1>
    </div>

    <div class="tarjeta">
        <div class="tabla-wrap">
            @if($notas->isEmpty())
                <p style="text-align: center; padding: 20px; color: #64748b;">
                    Aún no tienes notas registradas.
                </p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Nota</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notas as $nota)
                            <tr>
                                {{-- Nombre del curso --}}
                                <td>{{ $nota->asignacion->curso->nombre ?? 'Curso no asignado' }}</td>

                                {{-- La columna en tu base de datos se llama 'valor' --}}
                                <td>
                                    <strong>
                                        {{ $nota->valor ?? 'Sin nota' }}
                                    </strong>
                                </td>

                                {{-- Fecha de la nota --}}
                                <td>
                                    {{ $nota->fecha ? \Carbon\Carbon::parse($nota->fecha)->format('d/m/Y') : '-' }}
                                </td>

                                {{-- Condicional para el badge de estado --}}
                                <td>
                                    @if($nota->valor === null)
                                        <span class="badge" style="background:#e2e8f0; color:#64748b;">Pendiente</span>
                                    @elseif($nota->valor >= 11)
                                        <span class="badge badge-verde">Aprobado</span>
                                    @else
                                        <span class="badge badge-rojo">Desaprobado</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection
