<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use Illuminate\Support\Facades\Validator;

class ProductoController extends Controller
{
    public function ListarProductos(Request $request){
        return Producto::all();
    }

    public function ListarUnProducto(Request $request, $idProducto){
        return Producto::findOrFail($idProducto);
    }

    public function modificarEstadoDelProducto (Request $request, $idProducto){
        $producto = Producto::findOrFail($idProducto);

        if($producto -> estado != "en transito")
            return response(["resultado" => "Not Found"],404);

        $producto -> estado = "en domicilio";

        $producto->save();

        return $producto;
    }

    public function BuscarProductoPorCodigoRastreo (Request $request, $codRastreo) {
        try {
            $producto = Producto::where('codRastreo', $codRastreo)->firstOrFail();
            return $producto;
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }
    }

    public function SeguimientoProducto (request $request, $idProducto) {
        $producto = Producto::findOrFail($idProducto);

        $resultado = Producto::select(
            'productos.estado', 
            'gestiona.IDLote', 
            'vehiculos.matricula as matricula_vehiculo_flete', 
            'usuarios.primer_nombre as primer_nombre_chofer_flete', 
            'usuarios.primer_apellido as primer_apellido_chofer_flete',
            'vehiculo.matricula as matricula_vehiculo_reparte', 
            'usuario.primer_nombre as primer_nombre_chofer_reparto',
            'usuario.primer_apellido as primer_apellido_chofer_reparto' 
        )
        ->leftJoin('gestiona', 'productos.id', '=', 'gestiona.producto_id')
        ->leftJoin('vehiculos', 'gestiona.vehiculo_id', '=', 'vehiculos.id')
        ->leftJoin('maneja', 'vehiculos.id', '=', 'maneja.vehiculo_id')
        ->leftJoin('usuarios', 'maneja.usuario_id', '=', 'usuarios.id')
        ->leftJoin('reparte', 'productos.id', '=', 'reparte.producto_id')
        ->leftJoin('vehiculos as vehiculo', 'reparte.vehiculo_id', '=', 'vehiculo.id') 
        ->leftJoin('maneja as usuario_maneja', 'vehiculo.id', '=', 'usuario_maneja.vehiculo_id') 
        ->leftJoin('usuarios as usuario', 'usuario.id', '=', 'usuario_maneja.usuario_id') 
        ->where('productos.id', $idProducto)
        ->first();
        
        return $resultado;    

    }
                
}
