<?php

namespace App\Exceptions;

use Exception;

class RateLimitExceededException extends Exception
{
    public function __construct(string $action, int $remaining, int $maxAttempts)
    {
        $message = "Límite de {$action} excedido. Intentos restantes: {$remaining} de {$maxAttempts}.";
        parent::__construct($message, 429);
    }
}

