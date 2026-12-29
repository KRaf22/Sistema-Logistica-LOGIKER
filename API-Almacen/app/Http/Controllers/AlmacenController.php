<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Almacen;

class AlmacenController extends Controller
{
    public function ListarAlmacenes(Request $request){
        return Almacen::all();
    }

    public function ListarUnAlmacen(Request $request, $idAlmacen){
        return Almacen::findOrFail($idAlmacen);
    }
}
