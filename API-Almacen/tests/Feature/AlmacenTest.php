<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Almacen;
use App\Models\Usuario;
use Illuminate\Support\Facades\Http;

class AlmacenTest extends TestCase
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
            'username' => "funcionario@gmail.com",
            'password' => "12345678",
            'grant_type' => 'password',
            'client_id' => '1',
            'client_secret' => 'x21mzlq0ijQMy6IewvJcp5X9pzxjo79rfrldaboD',
        ]);

        $this->assertTrue(200==$response->status());

        $responseData = $response->json();

        $this->accessToken = $responseData['access_token'];

    }

    public function test_ListarAlmacenes()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->get('/api/almacenes');

        $response->assertStatus(200);

        $response->assertJsonStructure([
                 [
                    'id',
                    'departamento',
                    'calle',
                    'numero_puerta',
                    'latitud',
                    'longitud',
                    'telefono',
                    'capacidad',
                    'created_at',
                    'updated_at',
                    'deleted_at'
                ]
        ]);
        
    }

    public function test_ListarAlmacenExistente()
    {
        $estructura = [
            'id',
            'departamento',
            'calle',
            'numero_puerta',
            'latitud',
            'longitud',
            'telefono',
            'capacidad',
            'created_at',
            'updated_at',
            'deleted_at'
        ];

        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->get('/api/almacenes/900');

        $response->assertStatus(200);

        $response->assertJsonCount(11);

        $response->assertJsonStructure($estructura);
    }

    public function test_ListarAlmacenInexistente()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->get('api/almacenes/98992');

        $response->assertStatus(404);

    }

}
