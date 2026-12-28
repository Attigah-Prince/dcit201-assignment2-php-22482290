<?php
// Name: Attigah Prince Yaw
// Student ID: 22482290
// Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    return 'Amount: GHS ' . number_format($amount, 2)
        . ' | Method: ' . $method->getName()
        . ' | Fee: GHS ' . number_format($fee, 2)
        . ' | Total: GHS ' . number_format($amount + $fee, 2);
}
