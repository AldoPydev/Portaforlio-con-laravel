<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;


#[Fillable([
    'titulo',
    'imagen',
    'lenguaje',
    'descripcion',
    'pseudocodigo',
    'solucion',
    'respuesta',
])]
class Ejercicio extends Model
{
   //
}