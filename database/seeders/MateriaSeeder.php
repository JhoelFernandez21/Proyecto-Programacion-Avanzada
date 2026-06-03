<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Materia;

class MateriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Materia::create([

            'nombre' => 'Programación Avanzada',
            'credito' => 5,
            'docente' => 'Ing. Carlos Rojas',
            'nota' => 95,
            'estado' => 'Aprobado'

        ]);

        Materia::create([

            'nombre' => 'Base de Datos II',
            'credito' => 5,
            'docente' => 'Ing. Ana Pérez',
            'nota' => 88,
            'estado' => 'Aprobado'

        ]);

        Materia::create([

            'nombre' => 'Inteligencia Artificial',
            'credito' => 5,
            'docente' => 'Ing. Luis Flores',
            'nota' => 78,
            'estado' => 'Aprobado'

        ]);

        Materia::create([

            'nombre' => 'Redes II',
            'credito' => 5,
            'docente' => 'Ing. Marco García',
            'nota' => 62,
            'estado' => 'Aprobado'

        ]);

        Materia::create([

            'nombre' => 'Desarrollo Web',
            'credito' => 5,
            'docente' => 'Ing. Sofía Mendoza',
            'nota' => 51,
            'estado' => 'Cursando'

        ]);
    }
}