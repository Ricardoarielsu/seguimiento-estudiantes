<?php

namespace App\Services;

use App\Models\Estudiante;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EstudianteService

{
    private const NOTA_MINIMA = 7.0;

    public function paginar(
        ?string $buscar = null,
        ?int $carreraId = null,
        ?int $nivel = null,
        int $porPagina = 10,
    ): LengthAwarePaginator {
        $consulta = Estudiante::with('carrera');

        $termino = trim((string) $buscar);

        if ($termino !== '') {
            $consulta->where(function ($q) use ($termino) {
                $q->where('identificacion', 'like', "%{$termino}%")
                    ->orWhere('nombres', 'like', "%{$termino}%")
                    ->orWhere('apellidos', 'like', "%{$termino}%");
            });
        }

        if ($carreraId !== null) {
            $consulta->where('carrera_id', $carreraId);
        }

        if ($nivel !== null) {
            $consulta->where('nivel', $nivel);
        }

        return $consulta
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate($porPagina)
            ->withQueryString();
    }

    public function listarPorCarrera(int $carreraId): Collection
    {
        return Estudiante::where('carrera_id', $carreraId)
            ->orderBy('nombres')
            ->orderBy('apellidos')
            ->get();
    }

    public function guardar(array $dato): Estudiante
    {
        return Estudiante::create($dato);
    }

    public function actualizar(Estudiante $estudiante, array $dato): Estudiante
    {
        $estudiante->update($dato);
        return $estudiante;
    }

    public function eliminar(Estudiante $estudiante): void
    {
        $estudiante->delete();
    }
    
    public function listarTodos(): Collection
    {
        return Estudiante::orderBy('apellidos')
            ->orderBy('nombres')
            ->get();
    }

    public function resumenAcademico(Estudiante $estudiante): array
    {
        $estudiante->load(['carrera', 'calificaciones.materia']);

        $calificaciones = $estudiante->calificaciones;
        $totalMaterias  = $calificaciones->count();
        $aprobadas      = $calificaciones->where('nota', '>=', self::NOTA_MINIMA)->count();
        $reprobadas      = $totalMaterias - $aprobadas;
        $promedio       = $totalMaterias > 0 ? round($calificaciones->avg('nota'), 2) : null;
        $estado         = $promedio !== null ? ($promedio >= self::NOTA_MINIMA ? 'Aprobado' : 'Reprobado') : 'Sin calificaciones';
        
        return [
            'estudiante' => $estudiante,
            'total_materias' => $totalMaterias,
            'materias_aprobadas' => $aprobadas,
            'materias_reprobadas' => $reprobadas,
            'promedio' => $promedio,
            'estado' => $estado,
            'calificaciones' => $calificaciones,
        ];
       
    }
}
