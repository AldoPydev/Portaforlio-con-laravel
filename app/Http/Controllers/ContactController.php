<?php

namespace App\Http\Controllers;

//======= IMPORTAR REGLAS DE VALIDACIÓN FORM UPDATE ADMIN 
use App\Http\Requests\ContactRequest;

//======= IMPORTAR MODELO USER
use App\Models\Contact;

//======= IMPORTAR PARA VISTA COMPARTIDA
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        //OBTNER Y ORDENAR LOS MENSAJES
        $mensajes = Contact::latest()->get();
        $mensajeInicial = $mensajes->first();

        return view('admin.contacto.index', compact('mensajes', 'mensajeInicial'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("welcome.contacto");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContactRequest $contactRequest)
    {
        Contact::create($contactRequest->validated());

        return redirect()
        ->route('contacto.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contacto): JsonResponse
    {
            // CUERPO DEL MENSAJE EN FORMATO JSON 
        return response()->json([
            'id' => $contacto->id,
            'asunto' => $contacto->asunto,
            'nombre' => $contacto->name,
            'correo' => $contacto->email,
            'fecha' => $contacto->created_at->format('d-M.'),
            'cuerpo' => $contacto->message,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contacto)
    {
        //Eliminar registro
        $contacto->delete();

        return redirect()->route('admin.contacto.index');
    }
}
