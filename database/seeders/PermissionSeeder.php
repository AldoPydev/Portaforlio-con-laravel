<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

//=== IMPORTAR MODELO PERMISSIONS
class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //=== DEFINOR PERMISOS

        $permissions = [
            'Crear',
            'Ver',
            'Editar',
            'Eliminar'
        ];

        foreach( $permissions as $permission){

            //=== firstOrCreate - verifica si ya existe y actualiza 
            Permission::firstOrCreate([

                'name' => $permission
                
            ]);
        }


    }
}
