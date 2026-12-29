<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reparte;

class ReparteController extends Controller
{
    public function modificarFechaRealizacion (Request $request, $idReparte){
        $reparte = Reparte::findOrFail($idReparte);

        $reparte->fechaRealizacion = $request->post('fechaRealizacion');

        $reparte->save();

        return $reparte;
    }
}
