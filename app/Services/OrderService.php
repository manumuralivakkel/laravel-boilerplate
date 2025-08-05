<?php

namespace App\Services;

class OrderService
{
    protected $paymentService;

    public function __construct($paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function placeOrder($amount)
    {
        return $this->paymentService->charge($amount);
    }
}
