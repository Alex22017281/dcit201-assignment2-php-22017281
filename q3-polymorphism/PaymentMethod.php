<?php
declare(strict_types=1);

// Name: Alexander Yaw Amofah
// Student ID: 22017281
// Question 3: Polymorphism (PaymentMethod interface)

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
