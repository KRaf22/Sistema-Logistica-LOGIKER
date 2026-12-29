<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ManejaController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\ReparteController;
use App\Http\Controllers\RutaController;
use App\Http\Middleware\Autenticacion;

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

Route::prefix('vehiculos')->group(function () {
    Route::get('/{idVehiculo}', [VehiculoController::class,'ListarUnVehiculo']);
});

Route::prefix('usuarios')->group(function () {
    Route::get('/{idUsuario}', [UsuarioController::class,'ListarUnUsuario']);
    Route::post('/{idUsuario}', [UsuarioController::class,'ModificarUsuario'])->middleware(Autenticacion::class);
    Route::get('/verLotes/{idChofer}', [UsuarioController::class,'lotesAsignadosAlChofer'])->middleware(Autenticacion::class);
    Route::get('/{idChofer}/verProductos', [UsuarioController::class,'productosARepartir'])->middleware(Autenticacion::class);
});

Route::prefix('productos')->group(function () {
    Route::get('/', [ProductoController::class,'ListarProductos']);
    Route::get('/{idProducto}', [ProductoController::class,'ListarUnProducto']);
    Route::get('/modificar/{idProducto}', [ProductoController::class,'modificarEstadoDelProducto'])->middleware(Autenticacion::class);
    Route::get('/rastreo/{codRastreo}', [ProductoController::class,'BuscarProductoPorCodigoRastreo']);
    Route::get('/seguimiento/{idProducto}', [ProductoController::class,'SeguimientoProducto']);
});

Route::prefix('manejar')->group(function () {
    Route::get('/{idUsuario}/vehiculo', [ManejaController::class,'mostrarVehiculoAChofer'])->middleware(Autenticacion::class);
});

Route::prefix('lotes')->group(function () {
    Route::get('/{idLote}/productos', [LoteController::class,'mostrarProductosDeUnLote'])->middleware(Autenticacion::class);
});

Route::prefix('reparte')->group(function () {
    Route::post('/{idReparte}', [ReparteController::class,'modificarFechaRealizacion'])->middleware(Autenticacion::class);
});

Route::prefix('ruta')->group(function () {
    Route::get('/mostrarRuta/{idUsuario}', [RutaController::class,'mostrarRutaASeguir'])->middleware(Autenticacion::class);
});