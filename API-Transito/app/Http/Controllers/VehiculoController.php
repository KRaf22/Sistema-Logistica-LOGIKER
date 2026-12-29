<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Vehiculo;

class VehiculoController extends Controller
{
    public function ListarUnVehiculo(Request $request, $idVehiculo){
        return Vehiculo::findOrFail($idVehiculo);
    }
    
}
