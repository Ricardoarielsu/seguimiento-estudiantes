<?php

namespace App\Services;
use App\Models\Carrera;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CarreraService
{
    public function listarTodas(): Collection
    {
        return Carrera::orderBy('nombre')->get();
    }
    
    public function guardar(array $dato): Carrera
    {
        return Carrera::create($dato);
    }

    public function actualizar(Carrera $carrera, array $dato): Carrera
    {
        $carrera->update($dato);
        return $carrera;
    }

    public function paginar(int $cantidad = 10): LengthAwarePaginator
    {
        return Carrera::withCount(['materias', 'estudiantes'])
            ->orderBy('nombre')
            ->paginate($cantidad);
    }
    
    public function eliminar(Carrera $carrera): void
    {
        if ($carrera->estudiantes()->exists()|| $carrera->materias()->exists()) {
            throw new DomainException('No se puede eliminar la carrera porque tiene estudiantes o materias asociadas.');
        }

        $carrera->delete();
    }

    
}
