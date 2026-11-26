<?php

namespace App\Services;

use App\Exceptions\CuposInsuficientesException;
use App\Models\Reserva;
use App\Models\Salida;
use Illuminate\Support\Facades\DB;

class ServicioReservas
{
    /**
     * @param  array<int, array{salida_id: int, cantidad_personas: int}>  $items
     */
    public function reservar(int $clienteId, array $items): Reserva
    {
        // Todo o nada: cualquier excepción revierte la transacción completa.
        return DB::transaction(function () use ($clienteId, $items) {
            $reserva = Reserva::create([
                'cliente_id' => $clienteId,
                'fecha' => now()->toDateString(),
                'total' => 0,
            ]);

            $total = 0;

            // Bloquear siempre en el mismo orden evita interbloqueos.
            foreach (collect($items)->sortBy('salida_id') as $item) {
                $cantidad = (int) $item['cantidad_personas'];
                $salida = Salida::with('tour')->lockForUpdate()->findOrFail($item['salida_id']);

                // Descuento condicional y atómico: la verificación y la resta
                // ocurren en un mismo UPDATE, así no se sobrevende aunque la
                // base de datos ignore lockForUpdate (caso de SQLite).
                $filas = Salida::whereKey($salida->id)
                    ->where('cupos_disponibles', '>=', $cantidad)
                    ->decrement('cupos_disponibles', $cantidad);

                if ($filas === 0) {
                    throw new CuposInsuficientesException($salida->id);
                }

                // Se guarda el precio vigente del tour en el ítem.
                $precio = $salida->tour->precio_por_persona;

                $reserva->items()->create([
                    'salida_id' => $salida->id,
                    'cantidad_personas' => $cantidad,
                    'precio_unitario' => $precio,
                ]);

                $total += $precio * $cantidad;
            }

            $reserva->update(['total' => round($total, 2)]);

            return $reserva->load('items');
        }, 3); // reintenta hasta 3 veces si hay interbloqueo
    }
}
