<?php

namespace App\Services;

use App\Contracts\PaymentInterface;

class PaypalPaymentService implements PaymentInterface
{
    public function pay(float $amount): string
    {
        return "PayPal payment successful: " . $amount;
    }
}