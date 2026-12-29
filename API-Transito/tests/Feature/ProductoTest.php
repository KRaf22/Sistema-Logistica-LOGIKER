<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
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

    public function test_ListarProductos()
    {
        $response = $this->get('/api/productos');

        $response->assertStatus(200);

        $response->assertJsonStructure([
            [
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
                'codRastreo',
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
            'peso',
            'estado',
            'destino',
            'tipo',
            'forma_entrega',
            'remitente',
            'nombre_destinatario',
            'calle',
            'numero_puerta',
            'codRastreo',
            'created_at',
            'updated_at',
            'deleted_at'
        ];

        $response = $this->get('/api/productos/100');

        $response->assertStatus(200);

        $response->assertJsonCount(14);

        $response->assertJsonStructure($estructura);
    }

    public function test_ListarProductoInexistente()
    {
        $response = $this->get('/api/productos/98992');

        $response->assertStatus(404);
    }

    public function test_ModificarProductoExistenteEnTransito()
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
            'codRastreo',
            'created_at',
            'updated_at',
            'deleted_at'
        ];

        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->get('/api/productos/modificar/100');

        $response->assertStatus(200);

        $response->assertJsonStructure($estructura);

        $response->assertJson(['estado' => 'en domicilio']);
    }

    public function test_ModificarProductoExistenteConEstadoDiferenteATransito()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->get('/api/productos/modificar/500');

        $response->assertStatus(404);

        $response->assertJson([
            "resultado" => "Not Found"
        ]);
    }

    public function test_ModificarProductoInexistente()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->get('/api/productos/modificar/231331', [
            "estado" => 'en domicilio',
        ]);

        $response->assertStatus(404);
    }

    public function test_BuscarProductoPorCodigoRastreo()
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
            'codRastreo',
            'created_at',
            'updated_at',
            'deleted_at'
        ];

        $response = $this->get('/api/productos/rastreo/COD765');

        $response->assertStatus(200);

        $response->assertJsonCount(14);

        $response->assertJsonStructure($estructura);
    }

    public function test_BuscarProductoPorCodigoRastreoNoExistente()
    {
        $response = $this->get('/api/productos/rastreo/CODDDDD');

        $response->assertStatus(404);

        $response->assertJson(['message' => 'Producto no encontrado']);
    }

    public function test_SeguimientoProductoExistente()
    {
        $response = $this->get("/api/productos/seguimiento/150");

        $response->assertStatus(200);

        $response->assertJson([
            'estado' => "en central",
            'IDLote' => null,
            'matricula_vehiculo_flete' => null,
            'primer_nombre_chofer_flete' => null,
            'primer_apellido_chofer_flete' => null,
            'matricula_vehiculo_reparte' => null,
            'primer_nombre_chofer_reparto' => null,
            'primer_apellido_chofer_reparto' => null,
        ]);
    }

    public function testSeguimientoProductoNoExistente()
    {
        $response = $this->get('/api/productos/seguimiento/321321231');
        
        $response->assertStatus(404);
    }

    public function test_MostrarProductosDeUnLote()
    {
        $response = $this->withHeaders(['Authorization'=>'Bearer '.$this->accessToken])->get('/api/lotes/777/productos');

        $response->assertStatus(200);

    }

}
