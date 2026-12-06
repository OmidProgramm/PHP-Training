<?php

trait Logger
{
    public function log(string $message): void
    {
        $time = date('Y-m-d H:i:s');
        echo "[{$time}] {$message}" . PHP_EOL;
    }
}

class OrderService
{
    use Logger;

    public function createOrder(int $orderId): void
    {
      
        $this->log("سفارش جدید با شناسه #{$orderId} ثبت شد.");
    }
}

class PaymentService
{
    use Logger;

    public function pay(int $orderId, float $amount): void
    {
       
        $this->log("مبلغ {$amount} برای سفارش #{$orderId} پرداخت شد.");
    }
}


$order = new OrderService();
$order->createOrder(101);

$payment = new PaymentService();
$payment->pay(101, 250000);