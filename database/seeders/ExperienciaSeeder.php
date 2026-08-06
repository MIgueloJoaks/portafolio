<?php

namespace Database\Seeders;

use App\Models\Experiencia;
use Illuminate\Database\Seeder;

class ExperienciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $experiencias = [   
            [
                'empresa' => 'Empresa 1',
                'puesto' => 'Puesto 1',
                'descripcion' => 'Descripcion 1',
                'fecha_inicio' => '2020-01-01',
                'fecha_fin' => '2020-01-01',
                'actual' => false,
                'order' => 1,
            ],
            [
                'empresa' => 'Empresa 2',
                'puesto' => 'Puesto 2',
                'descripcion' => 'Descripcion 2',
                'fecha_inicio' => '2020-01-01',
                'fecha_fin' => '2020-01-01',
                'actual' => false,
                'order' => 2,
            ],
            [
                'empresa' => 'Empresa 3',
                'puesto' => 'Puesto 3',
                'descripcion' => 'Descripcion 3',
                'fecha_inicio' => '2020-01-01',
                'fecha_fin' => '2020-01-01',
                'actual' => false,
                'order' => 3,
            ],
        ];


        foreach ($experiencias as $experiencia) {
            Experiencia::create($experiencia);
        }
    }
}
