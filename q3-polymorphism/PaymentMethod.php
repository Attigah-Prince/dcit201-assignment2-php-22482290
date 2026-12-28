<?php
// Name: Attigah Prince Yaw
// Student ID: 22482290
// Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
