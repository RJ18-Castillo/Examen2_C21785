<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Salida;
use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservaTest extends TestCase
{
    use RefreshDatabase;

    private function crearCliente(): Cliente
    {
        return Cliente::create(['nombre' => 'Ana Mora', 'correo' => 'ana@example.com']);
    }

    private function crearSalida(int $precio, int $cupos): Salida
    {
        $tour = Tour::create([
            'nombre' => 'Cataratas',
            'precio_por_persona' => $precio,
            'duracion_horas' => 4,
        ]);

        return $tour->salidas()->create([
            'fecha' => now()->addWeek()->toDateString(),
            'cupos_disponibles' => $cupos,
        ]);
    }

    public function test_una_reserva_valida_con_dos_salidas_se_registra_y_descuenta_cupos(): void
    {
        $cliente = $this->crearCliente();
        $primera = $this->crearSalida(25000, 10);
        $segunda = $this->crearSalida(40000, 5);

        $respuesta = $this->postJson('/reservas', [
            'cliente_id' => $cliente->id,
            'items' => [
                ['salida_id' => $primera->id, 'cantidad_personas' => 2],
                ['salida_id' => $segunda->id, 'cantidad_personas' => 3],
            ],
        ]);

        $respuesta->assertCreated();

        $this->assertDatabaseCount('reservas', 1);
        $this->assertDatabaseCount('item_reservas', 2);
        $this->assertDatabaseHas('reservas', ['cliente_id' => $cliente->id, 'total' => 170000]);
        $this->assertDatabaseHas('item_reservas', [
            'salida_id' => $primera->id,
            'cantidad_personas' => 2,
            'precio_unitario' => 25000,
        ]);
        $this->assertDatabaseHas('item_reservas', [
            'salida_id' => $segunda->id,
            'cantidad_personas' => 3,
            'precio_unitario' => 40000,
        ]);

        $this->assertSame(8, $primera->fresh()->cupos_disponibles);
        $this->assertSame(2, $segunda->fresh()->cupos_disponibles);
    }

    public function test_si_la_segunda_salida_no_tiene_cupos_no_se_registra_nada(): void
    {
        $cliente = $this->crearCliente();
        $primera = $this->crearSalida(25000, 10);
        $segunda = $this->crearSalida(40000, 1);

        $respuesta = $this->postJson('/reservas', [
            'cliente_id' => $cliente->id,
            'items' => [
                ['salida_id' => $primera->id, 'cantidad_personas' => 2],
                ['salida_id' => $segunda->id, 'cantidad_personas' => 3],
            ],
        ]);

        $respuesta->assertUnprocessable();

        $this->assertDatabaseCount('reservas', 0);
        $this->assertDatabaseCount('item_reservas', 0);
        $this->assertSame(10, $primera->fresh()->cupos_disponibles);
        $this->assertSame(1, $segunda->fresh()->cupos_disponibles);
    }
}
