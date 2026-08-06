<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            [
                'nombre' => 'HTML',
                'categoria' => 'Frontend',
                'nivel' => "100",
                'order' => 1,
            ],
            [
                'nombre' => 'CSS',
                'categoria' => 'Frontend',
                'nivel' => "100",
                'order' => 2,
            ],
            [
                'nombre' => 'JavaScript',
                'categoria' => 'Frontend',
                'nivel' => "100",
                'order' => 3,
            ],
        ];
        
        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}
