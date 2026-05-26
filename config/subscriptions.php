<?php

return [
    /**
     * Días de gracia antes de suspender la suscripción por falta de pago.
     * Durante este período, la suscripción estará en estado 'past_due' (soft lock).
     */
    'grace_days' => env('SUBSCRIPTION_GRACE_DAYS', 7),
];

