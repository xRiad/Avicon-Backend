<?php

namespace App\Traits;

use Illuminate\Validation\ValidationException;
use Closure;

trait HandlesValidation
{
    /**
     * Wrap a validation call with exception handling.
     */
    public function withValidation(callable $callback)
    {
        try {
            return $callback();
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        }
    }
}
