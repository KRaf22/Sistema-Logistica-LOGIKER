<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Usuario;
use App\Models\Vehiculo;
use App\Models\Gestiona;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class UsuarioController extends Controller
{
    public function ListarUnUsuario(Request $request, $idUsuario){
        return Usuario::findOrFail($idUsuario);
    }

    public function ModificarUsuario(Request $request, $idUsuario){
        $usuario = Usuario::findOrFail($idUsuario);

        $validation = Validator::make($request->all(),[
            'usuario' => [
                'required',
                'email',
                Rule::unique('usuarios')->ignore($usuario->id),
            ],
            'ci' => [
                'required',
                'string',
                'max:8',
                Rule::unique('usuarios', 'ci')->ignore($usuario->id),
            ],
            'telefono' => [
                'sometimes',
                'nullable',
                'min:9',
                'max:12',
                Rule::unique('usuarios', 'telefono')->ignore($usuario->id),
            ],
            'password' => 'required|string|min:8',
            'primer_nombre' => 'required|alpha|min:3|max:20',
            'primer_apellido' => 'required|alpha|min:2|max:20',
            'segundo_apellido' => 'sometimes|nullable|alpha|min:2|max:20',
            'calle' => 'required|max:50|alpha_spaces',
            'numero_de_puerta' => 'required|alpha_num|max:8',
            'tipo' => 'required|in:chofer,funcionario,admin',
        ]);

        if($validation->fails())
            return response($validation->errors(),403);

        $usuario->usuario = $request->post('usuario');
        $usuario->password = Hash::make($request->post('password'));
        $usuario->tipo = $request->post('tipo');
        $usuario->ci = $request->post('ci');
        $usuario->primer_nombre = $request->post('primer_nombre');
        $usuario->primer_apellido = $request->post('primer_apellido');
        $usuario->segundo_apellido = $request->post('segundo_apellido');
        $usuario->calle = $request->post('calle');
        $usuario->numero_de_puerta = $request->post('numero_de_puerta');
        $usuario->telefono = $request->post('telefono');

        $usuario->save();

        return $usuario;
    }

    public function lotesAsignadosAlChofer($choferId)
    {
        $chofer = Usuario::findOrFail($choferId);
        
        if ($chofer->tipo !== 'chofer') {
            abort(403, 'Acceso prohibido');
        }

        $fechaConsulta = date('Y-m-d');

        $lotesDestinos = DB::table('gestiona')
        ->join('productos', 'gestiona.producto_id', '=', 'productos.id')
        ->join('maneja', 'gestiona.vehiculo_id', '=', 'maneja.vehiculo_id')
        ->select('gestiona.IDLote', 'productos.destino')
        ->where('maneja.usuario_id', $choferId)
        ->where('gestiona.fecha', $fechaConsulta)
        ->groupBy('gestiona.IDLote', 'productos.destino')
        ->get();

        return $this->direccionAlmacen($lotesDestinos);
    }

    public function direccionAlmacen($lotesDestinos) {

        foreach ($lotesDestinos as $loteDestino) {
            $almacenInfo = DB::table('almacenes')
                ->select('calle', 'numero_puerta')
                ->where('departamento', $loteDestino->destino)
                ->first();

            $loteDestino->calle_almacen = $almacenInfo->calle;
            $loteDestino->numero_puerta_almacen = $almacenInfo->numero_puerta;
        }

        return $lotesDestinos;
    }

    public function productosARepartir($choferId)
    {
        $chofer= Usuario::findOrFail($choferId);

        $vehiculoAsignado = $chofer->Vehiculo()
        ->orderBy('maneja.created_at', 'desc')
        ->first();

        $fechaReparto = date('Y-m-d');

        $productosARepartir = Producto::whereHas('Reparte', function ($query) use ($vehiculoAsignado, $fechaReparto) {
            $query->where('vehiculo_id', $vehiculoAsignado->id)
                ->where('fechaReparto', $fechaReparto);
        })->with('Reparte:id,producto_id')->get();

        return $productosARepartir;
    }
}
