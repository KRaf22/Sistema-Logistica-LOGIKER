<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Va;
use Illuminate\Support\Facades\Http;

class VaTest extends TestCase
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

    public function test_InsertarVa()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->post('/api/va',[
            'ruta_id' => 900,
            'almacen_id' => 900,
            'vehiculo_id' => 900,
            'fecha' => '2023-11-07',
            'horallegada' => '14:30',
            'horasalida' => '16:00',
        ]);

        $response->assertStatus(201);

        $response->assertJsonCount(9);

        $this->assertDatabaseHas('va', [
            'ruta_id' => 900,
            'almacen_id' => 900,
            'vehiculo_id' => 900,
            'fecha' => '2023-11-07',
            'horallegada' => '14:30',
            'horasalida' => '16:00',
        ]);

    }
}
