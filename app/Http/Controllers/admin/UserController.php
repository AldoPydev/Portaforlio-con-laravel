<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//======= IMPORTAR MODELO USER
use App\Models\User;

//======= IMPORTAR MODELO ROLES DE Spatie permissions
use Spatie\Permission\Models\Role;



class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(User $users)
    {
        $users = User::all();
        return view('admin.users.index', compact('users')) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, User $user)
    {
        //Validación de datos

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'nullable|array',
            'roles*' => 'exists:roles,id', 
                    ]);


            //encriptar contraseña 
            $data ['password'] = bcrypt($data['password']);

            //Crear usuario
            $user =User::create($data);

            //Asignar rol de usuario
            if(isset($data['roles'])){

            $user->roles()->attach($data['roles']);
            }

        return redirect()->route('admin.users.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user','roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //Validar datos 

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed' 
        ]);

        //Actualizar datos
        $user->name = $data['name'];
        $user->email = $data['email'];

        //Verificar contraseña y encriptar
        if(isset($data['password'])){
            $user->password = bcrypt($data['password']);
        }

        
        //Actualzir rol
        $user->roles()->sync($request->input('roles', []));

        //Actualziar usuario

        $user->save();
        //redireccionar al formulario

        return redirect()->route('admin.users.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //Eliminar registro
        $user->delete();

        return redirect()->route('admin.users.index');
    }
}
