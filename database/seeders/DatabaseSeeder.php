<?php

namespace Database\Seeders;

use App\Models\Calificacion;
use App\Models\Carrera;
use App\Models\Estudiante;
use App\Models\Materia;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $carrerasData = [
            [
                'nombre'        => 'Ingeniería en Software',
                'total_niveles' => 8,
                'materias'      => [
                    ['codigo' => 'SW-101', 'nombre' => 'Programación en Capas', 'nivel' => 3],
                    ['codigo' => 'SW-102', 'nombre' => 'Base de Datos', 'nivel' => 3],
                    ['codigo' => 'SW-201', 'nombre' => 'Ingeniería de Software', 'nivel' => 5],
                ],
            ],
            [
                'nombre'        => 'Derecho',
                'total_niveles' => 9,
                'materias'      => [
                    ['codigo' => 'DER-101', 'nombre' => 'Derecho Civil', 'nivel' => 2],
                    ['codigo' => 'DER-102', 'nombre' => 'Derecho Constitucional', 'nivel' => 4],
                    ['codigo' => 'DER-201', 'nombre' => 'Derecho Penal', 'nivel' => 6],
                ],
            ],
            [
                'nombre'        => 'Medicina',
                'total_niveles' => 10,
                'materias'      => [
                    ['codigo' => 'MED-101', 'nombre' => 'Anatomía Humana', 'nivel' => 1],
                    ['codigo' => 'MED-102', 'nombre' => 'Fisiología', 'nivel' => 3],
                    ['codigo' => 'MED-201', 'nombre' => 'Farmacología', 'nivel' => 6],
                ],
            ],
        ];

        foreach ($carrerasData as $item) {
            $carrera = Carrera::firstOrCreate(
                ['nombre' => $item['nombre']],
                ['total_niveles' => $item['total_niveles']]
            );

            $materias = collect();
            foreach ($item['materias'] as $mat) {
                $materias->push(Materia::firstOrCreate(
                    ['codigo' => $mat['codigo']],
                    [
                        'carrera_id' => $carrera->id,
                        'nombre'     => $mat['nombre'],
                        'nivel'      => $mat['nivel'],
                    ]
                ));
            }
//una explicacion que entienda que hacer cada parte del codigo
            // Crea 5 estudiantes por carrera con niveles válidos
            for ($i = 1; $i <= 5; $i++) {
                $estudiante = Estudiante::factory()->create([
                    'carrera_id' => $carrera->id,
                    'nivel'      => fake()->numberBetween(1, $carrera->total_niveles),
                ]);

                // Registra una nota por cada materia de su carrera
                foreach ($materias as $materia) {
                    Calificacion::create([
                        'estudiante_id' => $estudiante->id,
                        'materia_id'    => $materia->id,
                        'nota'          => fake()->randomFloat(2, 5, 10),
                    ]);
                }
            }
        }
    }
}