<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Support\Facades\Http;

class ProductoTest extends TestCase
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

    public function test_ListarProductos()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->get('/api/productos');

        $response->assertStatus(200);

        $response->assertJsonStructure([
                 [
                    'id',
                    'codRastreo',
                    'peso',
                    'estado',
                    'destino',
                    'tipo',
                    'forma_entrega',
                    'remitente',
                    'nombre_destinatario',
                    'calle',
                    'numero_puerta',
                    'created_at',
                    'updated_at',
                    'deleted_at'
                ]
        ]);
        
    }

    public function test_ListarProductoExistente()
    {
        $estructura = [
            'id',
            'codRastreo',
            'peso',
            'estado',
            'destino',
            'tipo',
            'forma_entrega',
            'remitente',
            'nombre_destinatario',
            'calle', 
            'numero_puerta',
            'created_at',
            'updated_at',
            'deleted_at'
        ];

        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->get('/api/productos/900');

        $response->assertStatus(200);

        $response->assertJsonCount(14);

        $response->assertJsonStructure($estructura);
    }

    public function test_ListarProductoInexistente()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])-> get('api/productos/98992');

        $response->assertStatus(404);

    }

    public function test_InsertarProducto()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])-> post('/api/productos',[
            "codRastreo" => "132BSA",
            "peso" => 10.5,
            "estado" => "en central",
            "destino" => "Maldonado",
            "tipo" => "Paquete chico",
            "forma_entrega" => "reparto",
            "remitente" => "Eduardo",
            "nombre_destinatario" => "Rafael",
            "calle" => "Ramon Anador",
            "numero_puerta" => "1531",
        ]);

        $response->assertStatus(201);

        $response->assertJsonCount(13);

        $this->assertDatabaseHas('productos', [
            "codRastreo" => "132BSA",
            "peso" => 10.5,
            "estado" => "en central",
            "destino" => "Maldonado",
            "tipo" => "Paquete chico",
            "forma_entrega" => "reparto",
            "remitente" => "Eduardo",
            "nombre_destinatario" => "Rafael",
            "calle" => "Ramon Anador",
            "numero_puerta" => "1531",
        ]);

    }

    public function test_EliminarProductoExistente()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->delete('/api/productos/1100');

        $response->assertStatus(200);

        $response->assertJsonFragment([
            "mensaje" => "El producto con id 1100 ha sido eliminado correctamente"
        ]);

       $this->assertDatabaseMissing('productos', [
        'id' => '1100',
        'deleted_at' => null
        ]);

        Producto::withTrashed()->where("id",1100)->restore();
    }

    public function test_EliminarProductoInexistente()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->delete('/api/productos/93223');

        $response->assertStatus(404);
    }

    public function test_ModificarProductoExistente()
    {
        $estructura = [
            'id',
            'peso',
            'estado',
            'destino',
            'tipo',
            'forma_entrega',
            'remitente',
            'nombre_destinatario',
            'calle', 
            'numero_puerta',
            'created_at',
            'updated_at',
            'deleted_at'
        ];

        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])-> post('/api/productos/1100',[
            "peso" => 80.77,
            "estado" => "en transito",
            "destino" => "Cerro Largo",
            "tipo" => "Paquete grande",
            "forma_entrega" => "reparto",
            "remitente" => "Kevin",
            "nombre_destinatario" => "Manuel",
            "calle" => "Perez Gomar",
            "numero_puerta" => "4146"
        ]);

        $response->assertStatus(200);

        $response->assertJsonStructure($estructura);

        $response->assertJsonFragment([
            "peso" => 80.77,
            "estado" => "en transito",
            "destino" => "Cerro Largo",
            "tipo" => "Paquete grande",
            "forma_entrega" => "reparto",
            "remitente" => "Kevin",
            "nombre_destinatario" => "Manuel",
            "calle" => "Perez Gomar",
            "numero_puerta" => "4146"
        ]);
    }

    public function test_ModificarProductoInexistente()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])-> post('/api/productos/231331',[
            "peso" => 80.77,
            "estado" => "en transito",
            "destino" => "Cerro Largo",
            "tipo" => "Paquete grande",
            "forma_entrega" => "reparto",
            "remitente" => "Kevin",
            "nombre_destinatario" => "Manuel",
            "calle" => "Perez Gomar",
            "numero_puerta" => "4146"
        ]);

        $response->assertStatus(404);

    }
    
}
