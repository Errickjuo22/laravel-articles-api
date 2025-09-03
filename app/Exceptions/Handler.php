<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Http\JsonResponse;

class Handler extends ExceptionHandler
{
    /**
     * Los niveles personalizados de log para los tipos de excepción.
     */
    protected $levels = [];

    /**
     * Las excepciones que no deben ser reportadas.
     */
    protected $dontReport = [];

    /**
     * Los inputs que nunca deben estar en la respuesta en caso de error de validación.
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Registrar los callbacks para el manejo de excepciones.
     */
    public function register(): void
    {
        // Puedes agregar reportes personalizados aquí si lo deseas
    }

    /**
     * Personalizar la respuesta JSON en caso de excepción.
     */
    public function render($request, Throwable $exception): JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
            'message' => $exception->getMessage(),
            'exception' => get_class($exception),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
        ], 500);
    }

    return parent::render($request, $exception);
}

}
