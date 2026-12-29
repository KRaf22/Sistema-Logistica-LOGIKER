<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="productos";

    protected $fillable=[
        "estado"
    ];

    public function Usuario(){
        return $this->belongsToMany(Usuario::class,"gestiona");
    }

    public function Reparte()
    {
        return $this->hasOne(Reparte::class, 'producto_id');
    }

    public function Gestiona()
    {
        return $this->hasOne(Gestiona::class, 'producto_id');
    }
}
