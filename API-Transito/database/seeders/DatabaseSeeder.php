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
        \App\Models\Vehiculo::factory(5)->create();
        \App\Models\Vehiculo::factory(1)->create(
            [ "id" => 100]
        );
        \App\Models\Vehiculo::factory(1)->create(
            [ "id" => 500]
        );

        \App\Models\Almacen::factory(1)->create(
            [ "id" => 100]
        );

        \App\Models\Ruta::factory(1)->create(
            [ "id" => 100]
        );

        \App\Models\Usuario::factory(5)->create();
        \App\Models\Usuario::factory(1)->create(
            [ "id" => 100,
            "tipo" => "chofer"
            ]
        );
        \App\Models\Usuario::factory(1)->create(
            [ "id" => 500,
            "tipo" => "chofer"
            ]
        );
        \App\Models\Usuario::factory(1)->create(
            [ "id" => 350,
            "tipo" => "funcionario"
            ]
        );

        \App\Models\Usuario::factory(1)->create(
            [ "usuario" => "transito@adinet.com",
            "password" => Hash::make("12345678"),
            "tipo" => "chofer"
            ]
        );

        \App\Models\Producto::factory(1)->create(
            [ 
            "id" => 100,
            "estado" => "en transito",
            "codRastreo" => "COD765"
            ]
        );
        \App\Models\Producto::factory(1)->create(
            [ 
            "id" => 500,
            "estado" => "en central"
            ]
        );
        \App\Models\Producto::factory(1)->create(
            [ 
            "id" => 150,
            "estado" => "en central"
            ]
        );

        \App\Models\Maneja::factory(1)->create();

        \App\Models\Reparte::factory(1)->create(
            ["id" => 100]
        );

        \App\Models\Gestiona::factory(1)->create(
            ["IDLote" => 777,]
        );

        \App\Models\Realiza::factory(1)->create();

        \App\Models\Parada::factory(1)->create();

    }
}
