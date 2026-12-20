<?php

namespace App\Services;

use App\Models\Materia;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class MateriaService
{
    public function paginar(?int $carreraId = null, ?int $nivel = null, int $porPagina = 10): LengthAwarePaginator
    {
        $consulta = Materia::with('carrera');

        if ($carreraId !== null) {
            $consulta->where('carrera_id', $carreraId);
        }

        if ($nivel !== null) {
            $consulta->where('nivel', $nivel);
        }

        return $consulta
            ->orderBy('nivel')
            ->orderBy('nombre')
            ->paginate($porPagina)
            ->withQueryString();
    }
    
    public function listarPorCarrera(int $carreraId): Collection
    {
        return Materia::where('carrera_id', $carreraId)
            ->orderBy('nivel')
            ->orderBy('nombre')
            ->get();
    }

    public function guardar(array $dato): Materia
    {
        return Materia::create($dato);
    }

    public function actualizar(Materia $materia, array $dato): Materia
    {
        $materia->update($dato);
        return $materia;
    }

    public function eliminar(Materia $materia): void
    {
        if ($materia->calificaciones()->exists()) {
            throw new DomainException('No se puede eliminar la materia porque tiene calificaciones asociadas.');
        }

        $materia->delete();
    }
   
}