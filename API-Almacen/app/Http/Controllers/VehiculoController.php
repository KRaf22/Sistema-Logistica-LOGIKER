<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculo;

class VehiculoController extends Controller
{
    public function ListarVehiculosTipoFlete(Request $request){
        $vehiculosFlete = Vehiculo::where('tipo', 'flete')->get();
        return $vehiculosFlete;
    }

}
