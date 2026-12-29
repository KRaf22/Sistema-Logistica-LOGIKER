<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Almacena;
use Illuminate\Support\Facades\Http;

class AlmacenaTest extends TestCase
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

    public function test_InsertarAlmacena()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->post('/api/almacena',[
            'almacen_id' => 900,
            'producto_id' => 900,
        ]);

        $response->assertStatus(201);

        $response->assertJsonCount(5);

        $this->assertDatabaseHas('almacena', [
            'almacen_id' => 900,
            'producto_id' => 900,
        ]);

    }

    public function test_ListarProductosEnUnAlmacen()
    {
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->accessToken])->get('/api/almacena/almacen/1100');

        $response->assertStatus(200);
    }

    public function test_ListarAlmacenDeUnProducto()
    {
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->accessToken])->get('/api/almacena/producto/1100');

        $response->assertStatus(200);
    }

    public function test_ListarAlmacenesConProductos()
    {
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->accessToken])->get('/api/almacena/almacenProducto');

        $response->assertStatus(200);
    }

}
