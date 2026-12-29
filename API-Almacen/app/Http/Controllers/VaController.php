<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Va;
use Illuminate\Support\Facades\Validator;

class VaController extends Controller
{
    public function InsertarVa (Request $request) {
        $validation = Validator::make($request->all(),[
            'almacen_id' => 'required|exists:almacenes,id',
            'ruta_id' => 'required|exists:rutas,id', 
            'vehiculo_id' => 'required|exists:vehiculos,id',
            'fecha' => 'required|date|before_or_equal:' . now()->format('Y-m-d'),
            'horallegada' => 'required|date_format:H:i',
            'horasalida' => 'required|date_format:H:i',
        ]);

        if($validation->fails())
            return response($validation->errors(),403);

        $va= new Va();

        $va -> almacen_id = $request -> post ('almacen_id');
        $va -> ruta_id = $request -> post ('ruta_id');
        $va -> vehiculo_id = $request -> post ('vehiculo_id');
        $va -> fecha = $request -> post ('fecha');
        $va -> horallegada = $request -> post ('horallegada');
        $va -> horasalida = $request -> post ('horasalida');

        $va -> save();

        return $va;
    }
}
