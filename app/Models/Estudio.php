<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudio extends Model
{
    protected $fillable =[
        'titulo',
        'plataforma',
        'proyectos',
        'repositorio',
        'fecha',
        'descripcion',
        'imagen',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }
}
