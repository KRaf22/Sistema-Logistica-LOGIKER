<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruta extends Model
{
    use HasFactory;
    
    protected $table="rutas";

    protected $fillable=[
        "destino",
    ];

    public function Paradas()
    {
        return $this->hasMany(Parada::class, 'ruta_id');
    }
}
