<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['titulo', 'descripcion', 'imagen', 'url', 'order'])]
class Proyecto extends Model
{
    protected function casts(): array
    {
        return [
            'order' => 'integer',
        ];
    }
}
