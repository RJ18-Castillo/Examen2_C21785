<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class CuposInsuficientesException extends Exception
{
    public function __construct(public readonly int $salidaId)
    {
        parent::__construct("No hay cupos suficientes en la salida {$salidaId}.");
    }

    public function render(): JsonResponse
    {
        return response()->json(['message' => $this->getMessage()], 422);
    }
}
