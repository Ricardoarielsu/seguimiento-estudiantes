<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carrera extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'total_niveles'];

    protected function casts(): array
    {
        return [
            'total_niveles' => 'integer',
        ];
    }

    public function materias(): HasMany
    {
        return $this->hasMany(Materia::class);
    }

    public function estudiantes(): HasMany
    {
        return $this->hasMany(Estudiante::class);
    }
}
