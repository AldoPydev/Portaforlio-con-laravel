<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Estudio;

//======= IMPORTAR REGLAS DE VALIDACIÓN FORM UPDATE ADMIN 
use App\Http\Requests\EstudioRequest;

//======= IMPORTAR LOCAL STORAGE
use Illuminate\Support\Facades\Storage;


class EstudioController extends Controller
{

    public function index()
    {
        $estudios = Estudio::all();
        return view('public.estudio.index', compact('estudios'));
    }


    public function create()
    {
        return view('admin.estudio.create');
    }


    public function store(EstudioRequest $request)
    {
    $data = $request->validated();

    if ($request->hasFile('imagen')) {
        $data['imagen'] = $request->file('imagen')->store('estudios/estudio-img', 'public');
    }

    Estudio::create($data);

    return redirect()
        ->route('admin.estudios.explorar')
        ->with('success', 'Estudio registrado correctamente.');
    }


    public function show(Estudio $estudio)
    {
        return view('public.estudio.show', compact('estudio'));
    }


    public function edit(Estudio $estudio)
    {
        return view('admin.estudio.edit', compact('estudio'));
    }

 
    public function update(EstudioRequest $request, Estudio $estudio)
    {
        //validacion de datos
        $data = $request->validated();
        //ruta de la imagen existente
        $rutaAnterior = $estudio->imagen;

        //Se subió una nueva imagen y se guarda
        if ($request->hasFile('imagen')) {
        $data['imagen'] = $request->file('imagen')->store('estudios/estudio-img', 'public');

        //Sin nueva imagen pero se elimino la existente.
    } elseif ($request->boolean('remove_imagen')) {

        $data['imagen'] = null;

    } else {
        //evita sobrescribir sino hay cambios
        unset($data['imagen']);
    }

    //Actualiza el registro
    $estudio->update($data);


    //limpieza segura del registro anterior
    //evita errores de imagen no encontrada
    if (
        $rutaAnterior &&
        $rutaAnterior !== $estudio->imagen &&
        Storage::disk('public')->exists($rutaAnterior)
    ) {
        Storage::disk('public')->delete($rutaAnterior);
    }

    return redirect()->route('admin.estudios.edit', compact('estudio'));
    }


    public function destroy(Estudio $estudio)
    {
        $estudio->delete();

        return redirect()->route('admin.estudios.explorar');
    }

        public function estudio_table(Estudio $estudio)
    {
        $estudios = Estudio::all();
        return view('admin.estudio.tabla', compact('estudios'));
    }
}
