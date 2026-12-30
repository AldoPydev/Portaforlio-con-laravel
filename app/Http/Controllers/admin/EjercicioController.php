<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\http\Requests\EjercicioRequest;
use App\Models\Ejercicio;

//======= IMPORTAR LOCAL STORAGE
use Illuminate\Support\Facades\Storage;

//======= IMPORTAR Traits
use App\Traits\HandlesModelImage;

class EjercicioController extends Controller
{

    public function index()
    {
        $ejercicios = Ejercicio::all();
        return view('public.ejercicio.index', compact('ejercicios'));
    }


    public function create()
    {
        return view('admin.ejercicio.create');
    }

    public function store(EjercicioRequest $request)
    {
        $data = $request->validated();

    if ($request->hasFile('imagen')) {
        $data['imagen'] = $request->file('imagen')->store('ejercicios/ejercicio-img', 'public');
    }

    Ejercicio::create($data);

    return redirect()
        ->route('admin.ejercicios.explorar')
        ->with('success', 'Ejercicio registrado correctamente.');

    }

    public function show(Ejercicio $ejercicio)
    {
        return view('public.ejercicio.show', compact('ejercicio'));
    }


    public function edit(Ejercicio $ejercicio)
    {
        return view('admin.ejercicio.edit', compact('ejercicio'));
    }


    use HandlesModelImage;

    public function update(EjercicioRequest $request, Ejercicio $ejercicio)
    {
$data = $request->validated();

        $this->updateWithImage(
            model: $ejercicio,
            request: $request,
            data: $data,
            column: 'imagen',
            folder: 'ejercicios/ejercicio-img',
            disk: 'public',
            removeInput: 'remove_imagen'
        );

        return redirect()
            ->route('admin.ejercicios.explorar')
            ->with('status', 'Ejercicio actualizado correctamente.');
    }




    public function destroy(Ejercicio $ejercicio)
    {
        $ejercicio->delete();

    
        return redirect()->route('admin.ejercicios.explorar');
    }

    public function ejercicio_table(Ejercicio $ejercicios)
    {
        $ejercicios = Ejercicio::all();
        return view('admin.ejercicio.tabla', compact('ejercicios'));
    }
}
