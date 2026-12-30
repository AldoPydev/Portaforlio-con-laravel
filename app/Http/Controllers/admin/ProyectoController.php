<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Proyecto;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Http\Requests\ProyectoRequest;
use Illuminate\Support\Facades\Storage;


class ProyectoController extends Controller
{
    
    public function index()
    {
        $proyectos = Proyecto::all();
        return view('public.proyecto.index', compact('proyectos'));
    }


    public function create()
    {
        return view('admin.proyecto.create');
    }


    public function store(ProyectoRequest $request)
    {
        $data = $request->validated();

            if ($request->hasFile('imagen')) {
                $data['imagen'] = $request->file('imagen')->store('proyectos/proyecto-img', 'public');
            }

            // Evita que Eloquent intente insertar el arreglo de archivos en una columna de proyectos
            unset($data['gallery'], $data['remove_imagen']);

            $proyecto = Proyecto::create($data);

            // Si hay imágenes en la galería, añádelas a la colección de Media Library
            if ($request->hasFile('gallery')) {
                $proyecto
                    ->addMultipleMediaFromRequest(['gallery'])
                    ->each(function ($fileAdder) {
                        $fileAdder->toMediaCollection('gallery');
                    });
            }

    return redirect()
        ->route('admin.proyectos.explorar')
        ->with('success', 'Registro creado correctamente.');

    }


    public function show(Proyecto $proyecto)
    {
        return view('public.proyecto.show', compact('proyecto'));
    }


    public function edit(Proyecto $proyecto)
    {
        return view('admin.proyecto.edit', compact('proyecto'));
    }


    public function update(ProyectoRequest $request, Proyecto $proyecto)
    {
        //validacion de datos
        $proyecto->update($request->validated());

            // 1. Eliminar solo las imágenes seleccionadas 
    $mediaIdsToDelete = $request->input('delete_media', []);

    if (! empty($mediaIdsToDelete)) {
        Media::query()
            ->where('model_type', $proyecto->getMorphClass())
            ->where('model_id', $proyecto->getKey())
            ->where('collection_name', 'gallery')
            ->whereIn('id', $mediaIdsToDelete)
            ->get()
            ->each->delete();
    }

    // 2. Agregar las imágenes nuevas
    if ($request->hasFile('gallery')) {
        $proyecto
            ->addMultipleMediaFromRequest(['gallery'])
            ->each(function ($fileAdder) {
                $fileAdder->toMediaCollection('gallery');
            });
    }


            return redirect()
        ->route('admin.proyectos.explorar')
        ->with('success', 'Proyecto actualizado correctamente.');

    }


    public function destroy(Proyecto $proyecto)
    {
        $proyecto->delete();

       return redirect()->route('admin.proyectos.explorar');
    }

            public function proyecto_table(Proyecto $proyectos)
    {
        $proyectos = Proyecto::all();
        return view('admin.proyecto.tabla', compact('proyectos'));
    }
}
