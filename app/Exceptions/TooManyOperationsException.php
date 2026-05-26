<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Excepción lanzada cuando se excede el rate limit de operaciones.
 */
class TooManyOperationsException extends RuntimeException
{
    public function __construct(string $message = 'Demasiadas operaciones en poco tiempo.')
    {
        parent::__construct($message);
    }
}

