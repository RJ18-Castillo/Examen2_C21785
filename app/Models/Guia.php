<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guia extends Model
{
    // Sin relaciones: la navegabilidad es solo Salida -> Guia
    protected $fillable = ['nombre', 'telefono'];
}
