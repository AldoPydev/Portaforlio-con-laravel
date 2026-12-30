<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

//Clases laravel Media
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;


#[Fillable([
    'titulo',
    'fecha',
    'lenguaje',
    'repositorio',
    'justifica',
    'descripcion',
    'imagen',
])]

class Proyecto extends Model implements HasMedia
{
    protected function casts(): array
    {
        return[
            'fecha' => 'date',
        ];
    }

        // importar trait
    use InteractsWithMedia; 
    
    // método de protección 
    protected $with = ['media'];

    //Registro de galeria
    
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('gallery');
    }


        public function registerMediaConversions(?Media $media = null): void
    {
        // Convertir todas las imágenes a formato webp
        $this->addMediaConversion('webp')
             ->format('webp')
             ->nonQueued(); 

        // Crear versión en miniatura y completa de la imagen. 
        $this->addMediaConversion('thumb')
            ->format('webp') 
            ->width(300)
            ->height(200)
            ->sharpen(10) 
            ->nonQueued();
    }

}
