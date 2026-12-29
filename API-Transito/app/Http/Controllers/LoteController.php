<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class LoteController extends Controller
{
    public function mostrarProductosDeUnLote($loteId) {

        $productosDelLote = Producto::join('gestiona', 'productos.id', '=', 'gestiona.producto_id')
            ->where('gestiona.IDLote', $loteId)
            ->get();

        return $productosDelLote;    
    }

}
