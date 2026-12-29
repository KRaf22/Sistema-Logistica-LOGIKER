<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gestiona;
use App\Models\Almacen;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class GestionaController extends Controller
{
    public function InsertarGestiona (Request $request){
        $validation = Validator::make($request->all(),[
            'producto_ids' => ['required', 'numeric_ids','exists:productos,id'],
            'vehiculo_id' => 'required|exists:vehiculos,id',
            'usuario_id' => 'required|exists:usuarios,id',
            'IDLote' => 'required|integer|min:1',
            'fecha' => 'required|date'
        ],[
            'producto_ids.required' => 'El campo de ID de Producto es obligatorio.',
            'producto_ids.numeric_ids' => 'El campo de ID de Producto debe contener IDs numéricos válidos.',
            'producto_ids.exists' => 'Uno o más ID de Producto proporcionados no son válidos.',
            'vehiculo_id.required' => 'El campo de ID de Vehículo es obligatorio.',
            'vehiculo_id.exists' => 'El ID de Vehículo proporcionado no es válido.',
            'usuario_id.required' => 'El campo de ID de Usuario es obligatorio.',
            'usuario_id.exists' => 'El ID de Usuario proporcionado no es válido.',
            'IDLote.required' => 'El campo de ID de Lote es obligatorio.',
            'IDLote.integer' => 'El campo de ID de Lote debe ser un número entero válido.',
            'IDLote.min' => 'El campo de ID de Lote debe ser mayor que :min.',
            'fecha.required' => 'El campo de Fecha es obligatorio.',
            'fecha.date' => 'El campo de Fecha debe ser una fecha válida.',
        ]);
    
        if($validation->fails())
            return response($validation->errors(),403);
    
        $productoIdsRaw = $request->post('producto_ids');
        $productoIds = preg_split('/\n/', str_replace("\r\n", "\n", $productoIdsRaw));
    
        foreach($productoIds as $productoId) {
            $gestiona = new Gestiona();
    
            $gestiona->producto_id = trim($productoId); 
            $gestiona->vehiculo_id = $request->input('vehiculo_id');
            $gestiona->usuario_id = $request->input('usuario_id');
            $gestiona->IDLote = $request->input('IDLote');
            $gestiona->fecha = $request->input('fecha');
    
            $gestiona->save();

            $gestionaArray[] = $gestiona;
        }
    
        return $gestionaArray;
    }

    public function VerLotes (Request $request, $idAlmacen) {
        $lotes = Gestiona::select('gestiona.IDLote', 'vehiculos.matricula', 'gestiona.fecha',  DB::raw('SUM(productos.peso) as pesoLote'))
            ->join('productos', 'productos.id', '=', 'gestiona.producto_id')
            ->join('almacena', 'almacena.producto_id', '=', 'productos.id')
            ->join('almacenes', 'almacenes.id', '=', 'almacena.almacen_id')
            ->join('vehiculos', 'vehiculos.id', '=', 'gestiona.vehiculo_id')
            ->where('almacenes.id', $idAlmacen)
            ->groupBy('gestiona.IDLote', 'vehiculos.matricula', 'gestiona.fecha')
            ->get();


        return $lotes;   
    }

    public function MostrarProductosDeUnLote(Request $request, $loteId) {

        $productosDelLote = Producto::join('gestiona', 'productos.id', '=', 'gestiona.producto_id')
            ->where('gestiona.IDLote', $loteId)
            ->get();

        return $productosDelLote;    
    }

}


