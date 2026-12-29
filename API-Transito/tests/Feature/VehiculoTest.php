<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Vehiculo;
use App\Models\Usuario;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


class VehiculoTest extends TestCase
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

    public function test_ListarVehiculoExistente()
    {
        $estructura = [
        'id',
        'matricula',
        'capacidad',
        'estado',
        'tipo',
        'created_at',
        'updated_at',
        'deleted_at'
        ];

        $response = $this->get('/api/vehiculos/100');

        $response->assertStatus(200);

        $response->assertJsonCount(8);

        $response->assertJsonStructure($estructura);
    }

    public function test_ListarVehiculoInexistente()
    {
        $response = $this->get('api/vehiculos/98992');

        $response->assertStatus(404);
    }


}
