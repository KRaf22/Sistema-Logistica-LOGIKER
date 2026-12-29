<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Almacen extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="almacenes";

    protected $fillable=[
        "latitud",
        "longitud",
        "telefono",
        "capacidad",
        "calle",
        "numero_puerta",
        "departamento"
    ];

    public function Productos(){
        return $this->belongsToMany(Producto::class,"almacena");
    }

    public function Usuarios(){
        return $this->hasMany(Usuario::class);
    }
}
