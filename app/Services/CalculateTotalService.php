<?php

namespace App\Services;

class CalculateTotalService
{
    public function calculateTotal(float $amount, float $tax): float
    {
        return $amount + ($amount * $tax / 100);
    }
}