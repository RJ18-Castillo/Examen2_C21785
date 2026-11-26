<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Salida extends Model
{
    protected $fillable = ['tour_id', 'guia_id', 'fecha', 'cupos_disponibles'];

    protected $casts = ['fecha' => 'date', 'cupos_disponibles' => 'integer'];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    // 0..1 guía. No hay relación hacia Reserva (navegabilidad Reserva -> Salida)
    public function guia(): BelongsTo
    {
        return $this->belongsTo(Guia::class);
    }
}
