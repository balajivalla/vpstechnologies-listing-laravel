<?php

// app/Services/CashfreeService.php
namespace App\Services;

class CashfreeService
{
    public function baseUrl(): string
    {
        return config('cashfree.environment') === 'production'
            ? 'https://api.cashfree.com'
            : 'https://sandbox.cashfree.com';
    }
}