<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Almacena;
use Illuminate\Support\Facades\Http;

class GestionaTest extends TestCase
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

    public function test_InsertarGestiona()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->post('/api/gestiona',[
            'producto_ids' => 900,
            'usuario_id' => 900,
            'vehiculo_id' => 900,
            'fecha' => '2023-11-08',
            'IDLote' => 1,
        ]);

        $response->assertStatus(200);

        $response->assertJsonCount(1);

        $this->assertDatabaseHas('gestiona', [
            'producto_id' => 900,
            'usuario_id' => 900,
            'vehiculo_id' => 900,
            'fecha' => '2023-11-08',
            'IDLote' => 1,
        ]);

    }

    public function test_VerLotes()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->get('/api/gestiona/verLotes/1100');

        $response->assertStatus(200);

    }

    public function test_MostrarProductosDeUnLote()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->get('/api/gestiona/verLotes/verPaquetes/2');

        $response->assertStatus(200);

    }


}
