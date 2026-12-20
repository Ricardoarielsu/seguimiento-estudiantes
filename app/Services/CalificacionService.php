<?php

namespace App\Services;

use App\Models\Calificacion;
use App\Models\Estudiante;
use App\Models\Materia;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CalificacionService
{
    public function paginar(?int $estudianteId = null, ?int $materiaId = null, int $porPagina = 10): LengthAwarePaginator
    {
        $consulta = Calificacion::with(['estudiante', 'materia']);

        if ($estudianteId !== null) {
            $consulta->where('estudiante_id', $estudianteId);
        }

        if ($materiaId !== null) {
            $consulta->where('materia_id', $materiaId);
        }

        return $consulta
            ->orderBy('id')
            ->paginate($porPagina)
            ->withQueryString();
    }

    private function validarMismaCarrera(int $estudianteId, int $materiaId): void
    {
        $estudiante = Estudiante::findOrFail($estudianteId);
        $materia = Materia::findOrFail($materiaId);

        if ($estudiante->carrera_id !== $materia->carrera_id) {
            throw new DomainException('El estudiante y la materia no pertenecen a la misma carrera.');
        }
    }

    public function guardar(array $dato): Calificacion
    {
        $this->validarMismaCarrera($dato['estudiante_id'], $dato['materia_id']);

        return Calificacion::create($dato);

    }

    public function actualizar(Calificacion $calificacion, array $dato): Calificacion
    {
        $this->validarMismaCarrera($dato['estudiante_id'], $dato['materia_id']);
        $calificacion->update($dato);

        return $calificacion;
    }

    public function eliminar(Calificacion $calificacion): void
    {
        $calificacion->delete();
    }
}
