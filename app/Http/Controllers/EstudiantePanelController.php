<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Matricula;
use App\Models\Nota;
use App\Models\Estudiante;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EstudiantePanelController extends Controller
{
    /** Devuelve el estudiante del usuario logueado o aborta con 403. */
    private function estudianteActual(): Estudiante
    {
        $estudiante = Auth::user()->estudiante;

        abort_if(!$estudiante, 403, 'Tu usuario no está vinculado a un estudiante.');

        return $estudiante;
    }

    public function cursos()
    {
        $estudiante = $this->estudianteActual();

        $matriculas = Matricula::with(['seccion', 'periodo'])
            ->where('estudiante_id', $estudiante->id)
            ->get();

        return view('estudiante.cursos', compact('estudiante', 'matriculas'));
    }

    public function notas()
    {
        $estudiante = $this->estudianteActual();

        $notas = Nota::with(['asignacion'])
            ->whereHas('matricula', function ($q) use ($estudiante) {
                $q->where('estudiante_id', $estudiante->id);
            })
            ->get();

        return view('estudiante.notas', compact('estudiante', 'notas'));
    }

    public function asistencia()
    {
        $estudiante = $this->estudianteActual();

        $asistencias = Asistencia::with(['justificacion', 'asignacion'])
            ->whereHas('matricula', function ($q) use ($estudiante) {
                $q->where('estudiante_id', $estudiante->id);
            })
            ->orderByDesc('fecha')
            ->get();

        $resumen = $asistencias->groupBy('estado')->map->count();

        return view('estudiante.asistencia', compact('estudiante', 'asistencias', 'resumen'));
    }

    // ====================================================================
    // MÉTODO AGREGADO (TU CÓDIGO UNIFICADO ADENTRO DE LA CLASE)
    // ====================================================================
    public function misNotas()
    {
        // 1. Obtener el usuario logueado
                // 1. Obtener el usuario logueado
        $user = Auth::user();

        // 2. Buscar el estudiante asociado a este usuario
        $estudiante = \App\Models\Estudiante::where('user_id', $user->id)->first();

        // Si no existe, lo regresamos con un error
        if (!$estudiante) {
            return redirect()->route('dashboard')->withErrors(['general' => 'No se encontró tu perfil de estudiante.']);
        }

        // 3. Buscar sus matrículas
        $matriculas = \Illuminate\Support\Facades\DB::table('asis_matriculas')
                        ->where('estudiante_id', $estudiante->id)
                        ->pluck('id'); // Sacamos solo los IDs de las matrículas

        // 4. Buscar las notas asociadas a esas matrículas
        $notas = \App\Models\Nota::whereIn('matricula_id', $matriculas)
                    ->with(['curso', 'periodo']) // Para que traiga los nombres
                    ->get();

        // 5. Enviar a la vista
        return view('estudiante.notas', compact('estudiante', 'notas'));
    }
}
