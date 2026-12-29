<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Almacena;
use App\Models\Almacen;
use App\Models\Producto;
use Illuminate\Support\Facades\Validator;

class AlmacenaController extends Controller
{
    public function InsertarAlmacena (Request $request) {
        $validation = Validator::make($request->all(),[
            'almacen_id' => 'required|exists:almacenes,id',
            'producto_id' => 'required|exists:productos,id',
        ]);

        if($validation->fails())
            return response($validation->errors(),403);

        $almacena= new Almacena();

        $almacena -> almacen_id = $request -> post ('almacen_id');
        $almacena -> producto_id = $request -> post ('producto_id');

        $almacena -> save();

        return $almacena;
    }

    public function ListarProductosEnUnAlmacen (Request $request, $idAlmacen) {
        $almacen= Almacen::findOrFail($idAlmacen);

        return $almacen -> Productos() -> get();
    }

    public function ListarAlmacenDelProducto (Request $request, $idProducto) {
        $producto= Producto::findOrFail($idProducto);

        return $producto -> Almacen() -> get();
    }

    public function ListarAlmacenesConProductos (Request $request) {
        return Almacen::With("Productos") -> get();
    }

}
