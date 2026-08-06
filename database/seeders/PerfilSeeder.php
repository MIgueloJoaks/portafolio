<?php

namespace Database\Seeders;

use App\Models\Perfil;
use Illuminate\Database\Seeder;

class PerfilSeeder extends Seeder
{
    public function run(): void
    {
            $perfiles = [
            [
                'nombre' => 'Miguel Angel',
                'titulo' => 'Desarrollador Web',
                'bio' => 'Soy un desarrollador web con 5 años de experiencia en el desarrollo de aplicaciones web y móviles.',
                'foto' => 'perfiles/miguel.jpg',
                'email' => 'miguel@gmail.com',
                'github' => 'https://github.com/miguelangelgarcia',
                'linkedin' => 'https://www.linkedin.com/in/miguelangelgarcia',
            ],
            [
                'nombre' => 'Juan Perez',
                'titulo' => 'Desarrollador Web',
                'bio' => 'Soy un desarrollador web con 5 años de experiencia en el desarrollo de aplicaciones web y móviles.',
                'foto' => 'perfiles/juan.jpg',
                'email' => 'juan@gmail.com',
                'github' => 'https://github.com/juanperez',
                'linkedin' => 'https://www.linkedin.com/in/juanperez',
            ],
            [
                'nombre' => 'Maria Lopez',
                'titulo' => 'Desarrolladora Web',
                'bio' => 'Soy una desarrolladora web con 5 años de experiencia en el desarrollo de aplicaciones web y móviles.',
                'foto' => 'perfiles/maria.jpg',
                'email' => 'maria@gmail.com',
                'github' => 'https://github.com/marialopez',
                'linkedin' => 'https://www.linkedin.com/in/marialopez',
            ],
        ];

        foreach ($perfiles as $perfil) {
            Perfil::create($perfil);
        }
    }
}