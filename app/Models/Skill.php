<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre', 'categoria', 'nivel', 'order'])]
class Skill extends Model
{
    protected function casts(): array
    {
        return [
            'nivel' => 'integer',
            'order' => 'integer',
        ];
    }
}
