<?php
declare(strict_types=1);

// Name: Alexander Yaw Amofah
// Student ID: 22017281
// Question 2: Inheritance (ElectronicItem subclass)

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getWarrantyMonths(): int
    {
        return $this->warrantyMonths;
    }

    public function getElectronicSummary(): string
    {
        return $this->getSummary() . " [Warranty: " . $this->warrantyMonths . " months]";
    }
}
