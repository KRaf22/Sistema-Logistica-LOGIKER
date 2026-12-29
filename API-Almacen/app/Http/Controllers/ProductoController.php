<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function ListarProductos(Request $request){
        return Producto::all();
    }

    public function ListarUnProducto(Request $request, $idProducto){
        return Producto::findOrFail($idProducto);
    }

    public function InsertarProducto(Request $request){
        $validation = Validator::make($request->all(),[
            'codRastreo' => 'required|alpha_num|size:6|unique:productos,codRastreo',
            'peso' => 'required|between:0.01,9999.99|numeric',
            'estado' => 'required|in:en central,en transito,almacen final,en domicilio',
            'destino' => 'required|alpha_spaces',
            'tipo' => 'required|in:Carta,Sobre chico,Sobre grande,Paquete chico,Paquete mediano,Paquete grande,Otro',
            'forma_entrega' => 'required|in:pick up,reparto',
            'remitente' => 'required|min:3|max:50|alpha_spaces',
            'nombre_destinatario' => 'required|min:3|max:50|alpha_spaces',
            'calle' => 'nullable|max:50|alpha_spaces',
            'numero_puerta' => 'nullable|string|max:8'
        ]);

        if($validation->fails())
            return response($validation->errors(),403);

        $producto=new Producto();

        $producto -> codRastreo = $request -> post ('codRastreo');
        $producto -> peso = $request -> post ('peso');
        $producto -> estado = $request -> post ('estado');
        $producto -> destino = $request -> post ('destino');
        $producto -> tipo = $request -> post ('tipo');
        $producto -> forma_entrega = $request -> post ('forma_entrega');
        $producto -> remitente = $request -> post ('remitente');
        $producto -> nombre_destinatario = $request -> post ('nombre_destinatario');
        $producto -> calle = $request -> post ('calle');
        $producto -> numero_puerta = $request -> post ('numero_puerta');

        $producto -> save();

        return $producto;
    }

    public function EliminarProducto(Request $request, $idProducto){
        $producto=Producto::findOrFail($idProducto);

        $producto -> delete();

        return [
            "mensaje" => "El producto con id $idProducto ha sido eliminado correctamente"
        ];
    }

    public function ModificarProducto(Request $request, $idProducto){
        $producto=Producto::findOrFail($idProducto);

        $validation = Validator::make($request->all(),[
            'peso' => 'required|between:0.01,9999.99|numeric',
            'estado' => 'required|in:en central,en transito,almacen final,en domicilio',
            'destino' => 'required|alpha_spaces',
            'tipo' => 'required|in:Carta,Sobre chico,Sobre grande,Paquete chico,Paquete mediano,Paquete grande,Otro',
            'forma_entrega' => 'required|in:pick up,reparto',
            'remitente' => 'required|min:3|max:50|alpha_spaces',
            'nombre_destinatario' => 'required|min:3|max:50|alpha_spaces',
            'calle' => 'nullable|max:50|alpha_spaces',
            'numero_puerta' => 'nullable|string|max:8'
        ]);

        if($validation->fails())
            return response($validation->errors(),403);

        $producto -> update($request->all());

        $producto -> save();

        return $producto;

    }
}

