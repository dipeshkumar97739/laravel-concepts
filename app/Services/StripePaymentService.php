<?php

namespace App\Services;

use App\Contracts\PaymentInterface;

class StripePaymentService implements PaymentInterface
{
    public function pay(float $amount): string
    {
        return "Stripe payment successful: " . $amount;
    }
}