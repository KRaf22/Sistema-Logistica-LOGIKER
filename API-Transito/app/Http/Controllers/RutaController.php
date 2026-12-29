<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class RutaController extends Controller
{
    public function mostrarRutaASeguir(Request $request, $idUsuario) {
        $usuario = Usuario::findOrFail($idUsuario);
    
        $vehiculoAsignado = $usuario->Vehiculo()
            ->whereNull('maneja.deleted_at') 
            ->orderBy('maneja.created_at', 'desc')
            ->first();
    
       
        $ruta = $vehiculoAsignado->Ruta()
            ->whereNull('realiza.deleted_at') 
            ->orderBy('realiza.created_at', 'desc')
            ->first(); 

        $paradas = $ruta->paradas()->whereNull('deleted_at')->get();
        
        return $paradas;
    }
}
