<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Usuario;
use Illuminate\Support\Facades\Http;

class UsuarioTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */

    private $accessToken;

    public function setUp(): void
    {
          parent::setUp();
 
          $response = Http::post('http://localhost:8000/oauth/token', [
             'username' => "transito@adinet.com",
             'password' => "12345678",
             'grant_type' => 'password',
             'client_id' => '1',
             'client_secret' => 'x21mzlq0ijQMy6IewvJcp5X9pzxjo79rfrldaboD',
         ]);

         $this->assertTrue(200==$response->status());

         $responseData = $response->json();
 
         $this->accessToken = $responseData['access_token'];
    }

    public function test_ListarUsuarioExistente()
    {
        $estructura = [
            'id',
            'usuario',
            'ci',
            'primer_nombre',
            'primer_apellido',
            'segundo_apellido',
            'calle',
            'numero_de_puerta',
            'tipo',
            'telefono',
            'almacen_id',
            'created_at',
            'updated_at',
            'deleted_at'
        ];

        $response = $this->get('/api/usuarios/100');

        $response->assertStatus(200);

        $response->assertJsonCount(16);

        $response->assertJsonStructure($estructura);
    }

    public function test_ListarUsuarioInexistente()
    {
        $response = $this->get('/api/usuarios/98992');

        $response->assertStatus(404);
    }

    public function test_ModificarUsuarioExistente()
    {
        $estructura = [
            'id',
            'usuario',
            'password',
            'tipo',
            'ci',
            'primer_nombre',
            'primer_apellido',
            'segundo_apellido',
            'calle',
            'numero_de_puerta',
            'telefono',
            'almacen_id',
            'created_at',
            'updated_at',
            'deleted_at'
        ];

        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->post('/api/usuarios/100', [
            "usuario" => 'otrocorreo@live.com',
            "password" => 'nuevopassword',
            "tipo" => 'funcionario',
            "ci" => '53227185',
            "primer_nombre" => 'Manuel',
            "primer_apellido" => 'Gonzalez',
            "segundo_apellido" => null,
            "calle" => 'Av Italia',
            "numero_de_puerta" => '1333',
            "telefono" => '918273645'
        ]);

        $response->assertStatus(200);

        $response->assertJsonStructure($estructura);

        $response->assertJsonFragment([
            "usuario" => 'otrocorreo@live.com',
            "tipo" => 'funcionario',
            "ci" => '53227185',
            "primer_nombre" => 'Manuel',
            "primer_apellido" => 'Gonzalez',
            "segundo_apellido" => null,
            "calle" => 'Av Italia',
            "numero_de_puerta" => '1333',
            "telefono" => '918273645'
        ]);
    }

    public function test_ModificarUsuarioInexistente()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->post('/api/usuarios/231331', [
            "usuario" => 'correo@gmail.com',
            "password" => 'nuevopassword',
            "tipo" => 'admin',
            "ci" => 53227239,
            "primer_nombre" => 'Manuel',
            "primer_apellido" => 'Gonzalez',
            "segundo_apellido" => NULL,
            "calle" => 'Av Italia',
            "numero_de_puerta" => '1333'
        ]);

        $response->assertStatus(404);
    }
    
    public function test_ProductosARepartir()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->get('/api/usuarios/100/verProductos');

        $response->assertStatus(200);

        $response->assertJsonCount(1);
    }


}
