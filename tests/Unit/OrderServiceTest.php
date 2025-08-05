<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\OrderService;
use App\Services\PaymentService;
use Phake;

class OrderServiceTest extends TestCase
{
    public function testOrderServiceCallsPaymentService()
    {
        $mockPaymentService = Phake::mock(PaymentService::class);

        $orderService = new OrderService($mockPaymentService);
        $orderService->placeOrder(100);

        Phake::verify($mockPaymentService)->charge(100);
    }
}
