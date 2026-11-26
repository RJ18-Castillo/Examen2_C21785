<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemReserva extends Model
{
    protected $table = 'item_reservas';

    protected $fillable = ['reserva_id', 'salida_id', 'cantidad_personas', 'precio_unitario'];

    protected $casts = ['cantidad_personas' => 'integer', 'precio_unitario' => 'decimal:2'];

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }

    public function salida(): BelongsTo
    {
        return $this->belongsTo(Salida::class);
    }
}
