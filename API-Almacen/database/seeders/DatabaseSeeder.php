<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        \App\Models\Producto::factory(5)->create();
        \App\Models\Producto::factory(1)->create(
            [ "id" => 900]
        );
        \App\Models\Producto::factory(1)->create(
            [ "id" => 1100]
        );

        \App\Models\Almacen::factory(5)->create();
        \App\Models\Almacen::factory(1)->create(
            [ "id" => 900]
        );
        \App\Models\Almacen::factory(1)->create(
            [ "id" => 1500]
        );

        \App\Models\Usuario::factory(5)->create();
        \App\Models\Usuario::factory(1)->create(
            [ "id" => 900,
            "tipo" => "funcionario"
            ]
        );
        \App\Models\Usuario::factory(1)->create(
            [ "id" => 1100]
        );
        \App\Models\Usuario::factory(1)->create(
            [ "usuario" => "funcionario@gmail.com",
            "password" => Hash::make("12345678"),
            "tipo" => "funcionario"
            ]
        );

        \App\Models\Almacena::factory(1)->create(
            [ "id" => 900]
        );

        \App\Models\Vehiculo::factory(5)->create();
        \App\Models\Vehiculo::factory(1)->create(
            [ "id" => 900,
            "tipo" => "flete"
            ]
        );
        \App\Models\Vehiculo::factory(1)->create(
            [ "id" => 1100,
            "tipo" => "flete"
            ]
        );

        \App\Models\Gestiona::factory(1)->create(
            [ "id" => 900,
            "IDLote" => 2
            ]
        );

        \App\Models\Ruta::factory(1)->create(
            [ "id" => 900]
        );
    }
}
