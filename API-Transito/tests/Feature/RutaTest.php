<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Ruta;
use Illuminate\Support\Facades\Http;

class RutaTest extends TestCase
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

    public function test_MostrarRutaASeguir()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->get("/api/ruta/mostrarRuta/100");

        $response->assertStatus(200);

        $response->assertJsonStructure([
            '*' => [
                'id',
                'ruta_id',
                'latitud',
                'longitud',
                'created_at',
                'updated_at',
                'deleted_at',
            ]
        ]);

    }
}
