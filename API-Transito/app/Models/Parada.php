<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parada extends Model
{
    use HasFactory;

    protected $table="paradas";

    protected $fillable=[
        "ruta_id",
        "longitud",
        "latitud",
    ];
}
