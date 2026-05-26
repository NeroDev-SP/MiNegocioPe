<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Excepción lanzada cuando se excede el límite del plan.
 */
class PlanLimitExceededException extends RuntimeException
{
    public function __construct(string $message = 'Has alcanzado el límite de tu plan.')
    {
        parent::__construct($message);
    }
}

