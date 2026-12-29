<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlmacenController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AlmacenaController;
use App\Http\Controllers\GestionaController;
use App\Http\Middleware\Autenticacion;
use App\Http\Controllers\VaController;
use App\Http\Controllers\VehiculoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('almacenes')->group(function () {
    Route::get('/', [AlmacenController::class,'ListarAlmacenes']);
    Route::get('/{idAlmacen}', [AlmacenController::class,'ListarUnAlmacen'])->middleware(Autenticacion::class);
});

Route::prefix('productos')->group(function () {
    Route::get('/', [ProductoController::class,'ListarProductos'])->middleware(Autenticacion::class);
    Route::get('/{idProducto}', [ProductoController::class,'ListarUnProducto'])->middleware(Autenticacion::class);
    Route::post('/', [ProductoController::class,'InsertarProducto']);
    Route::post('/{idProducto}', [ProductoController::class,'ModificarProducto'])->middleware(Autenticacion::class);
    Route::delete('/{idProducto}', [ProductoController::class,'EliminarProducto'])->middleware(Autenticacion::class);
});

Route::prefix('usuarios')->group(function () {
    Route::get('/', [UsuarioController::class,'ListarUsuarios'])->middleware(Autenticacion::class);
    Route::get('/{idUsuario}', [UsuarioController::class,'ListarUnUsuario'])->middleware(Autenticacion::class);
    Route::post('/{idUsuario}', [UsuarioController::class,'ModificarUsuario'])->middleware(Autenticacion::class);
    Route::get('almacen/productos/{idUsuario}', [UsuarioController::class,'VerProductos']);
});

Route::prefix('almacena')->group(function () {
    Route::get('/almacen/{idAlmacen}', [AlmacenaController::class,'ListarProductosEnUnAlmacen'])->middleware(Autenticacion::class);
    Route::get('/producto/{idProducto}', [AlmacenaController::class,'ListarAlmacenDelProducto'])->middleware(Autenticacion::class);
    Route::get('/almacenProducto', [AlmacenaController::class,'ListarAlmacenesConProductos'])->middleware(Autenticacion::class);
    Route::post('/', [AlmacenaController::class,'InsertarAlmacena'])->middleware(Autenticacion::class);
});

Route::prefix('gestiona')->group(function () {
    Route::post('/', [GestionaController::class,'InsertarGestiona'])->middleware(Autenticacion::class);
    Route::get('/verLotes/{idAlmacen}', [GestionaController::class,'VerLotes'])->middleware(Autenticacion::class);
    Route::get('/verLotes/verPaquetes/{idLote}', [GestionaController::class,'MostrarProductosDeUnLote'])->middleware(Autenticacion::class);

});

Route::prefix('va')->group(function () {
    Route::post('/', [VaController::class,'InsertarVa'])->middleware(Autenticacion::class);
});

Route::prefix('vehiculos')->group(function () {
    Route::get('/', [VehiculoController::class,'ListarVehiculosTipoFlete'])->middleware(Autenticacion::class);
});


