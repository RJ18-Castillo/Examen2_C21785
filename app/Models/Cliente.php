<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $fillable = ['nombre', 'correo'];

    // Bidireccional: un cliente tiene 0..* reservas
    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }
}
