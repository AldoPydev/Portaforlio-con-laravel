<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

//Importar modelo roles 
use Spatie\Permission\Models\Role;


class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Definir roles y permisos

        $roles = [

            'Administrador' => [
            'Crear',
            'Ver',
            'Editar',
            'Eliminar'
            ],

            'Encargado' => [
                'Crear',
                'Ver',
                'Editar'
            ]
        ];

        foreach( $roles as $name => $permissions){

            // firstOrCreate - verifica si ya existe y actualiza 

            $role = Role::firstOrCreate([

                'name' => $name
                
            ]);

	
	        // permisos relacionados por medio de un array
            $role->syncPermissions($permissions);
        }

    }
}
