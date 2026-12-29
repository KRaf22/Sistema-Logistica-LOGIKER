<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Maneja;
use App\Models\Usuario;
use App\Models\Vehiculo;


class ManejaController extends Controller
{
    public function mostrarVehiculoAChofer(Request $request, $idUsuario) {
        $usuario = Usuario::findOrFail($idUsuario);
    
        $vehiculoAsignado = $usuario->Vehiculo()
            ->whereNull('maneja.deleted_at') 
            ->orderBy('maneja.created_at', 'desc')
            ->first();
    
        if ($vehiculoAsignado) {
            return $vehiculoAsignado;
        }
    
        return response()->json(['message' => 'El usuario no tiene ningún vehículo asignado.'], 200);
    }
}
