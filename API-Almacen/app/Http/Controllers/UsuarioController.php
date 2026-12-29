<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    public function ListarUsuarios(Request $request){
        return Usuario::all();
    }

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

    public function VerProductos($idUsuario) {
        $usuario = Usuario::findOrFail($idUsuario);
        
        $almacen = $usuario->Almacen;
    
        $productosEnAlmacen = $almacen->Productos()
            ->whereNull('almacena.deleted_at')
            ->get();
    
        return $productosEnAlmacen;
    }
    

}
