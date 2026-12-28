<?php
declare(strict_types=1);

// Name: Alexander Yaw Amofah
// Student ID: 22017281
// Question 3: Polymorphism (BankTransfer class)

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
        $trimmed = trim($bankName);
        if ($trimmed === '') {
            throw new InvalidArgumentException("Bank name cannot be empty.");
        }
        $this->bankName = $trimmed;
    }

    public function getName(): string
    {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
