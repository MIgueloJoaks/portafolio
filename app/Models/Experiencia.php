<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['empresa', 'puesto', 'descripcion', 'fecha_inicio', 'fecha_fin', 'actual', 'order'])]
class Experiencia extends Model
{
    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'actual' => 'boolean',
            'order' => 'integer',
        ];
    }
}
