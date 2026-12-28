<?php
declare(strict_types=1);

// Name: Alexander Yaw Amofah
// Student ID: 22017281
// Question 2: Inheritance (SmartPhone subclass)

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getStorageGb(): int
    {
        return $this->storageGb;
    }

    public function getSmartPhoneSummary(): string
    {
        return $this->getElectronicSummary() . " [Storage: " . $this->storageGb . " GB]";
    }
}
