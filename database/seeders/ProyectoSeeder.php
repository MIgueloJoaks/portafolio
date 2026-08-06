<?php

namespace Database\Seeders;

use App\Models\Proyecto;
use Illuminate\Database\Seeder;

class ProyectoSeeder extends Seeder
{
    public function run(): void
    {
        $proyectos = [
            [
                'titulo' => 'Portafolio y CV Web',
                'descripcion' => 'Sitio personal construido con Laravel, con panel admin para gestionar proyectos.',
                'imagen' => 'proyectos/portafolio.jpg',
                'url' => 'https://github.com/tu-usuario/portafolio-cv',
                'order' => 1,
            ],
            [
                'titulo' => 'Sistema de Inventario',
                'descripcion' => 'Microservicio en Laravel para control de stock con API REST.',
                'imagen' => 'proyectos/inventario.jpg',
                'url' => 'https://github.com/tu-usuario/inventario-api',
                'order' => 2,
            ],
            [
                'titulo' => 'App de Gestión de Tareas',
                'descripcion' => 'CRUD de tareas con autenticación y roles de usuario.',
                'imagen' => 'proyectos/tareas.jpg',
                'url' => 'https://github.com/tu-usuario/tareas-app',
                'order' => 3,
            ],
        ];

        foreach ($proyectos as $proyecto) {
            Proyecto::create($proyecto);
        }
    }
}
