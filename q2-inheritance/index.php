<?php
declare(strict_types=1);

// Name: Alexander Yaw Amofah
// Student ID: 22017281
// Question 2: Inheritance (Test Program)

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "=== Q2: Inheritance (Campus Shop Products) ===\n";

$today = '2026-12-28';

$expiredFood = new FoodItem("Fresh Milk 1L", 28.00, "FD-001", "2026-11-15");
$freshFood = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-002", "2027-06-30");
$laptop = new ElectronicItem("Campus Laptop Stand", 180.00, "EL-010", 12);
$phone = new SmartPhone("Tecno Camon 30", 2400.00, "SP-101", 24, 256);

echo $expiredFood->getFoodSummary() . "\n";
echo $freshFood->getFoodSummary() . "\n";
echo $laptop->getElectronicSummary() . "\n";
echo $phone->getSmartPhoneSummary() . "\n\n";

echo "Is " . $expiredFood->getSku() . " expired on $today? " . ($expiredFood->isExpired($today) ? "Yes" : "No") . "\n";
echo "Is " . $freshFood->getSku() . " expired on $today? " . ($freshFood->isExpired($today) ? "Yes" : "No") . "\n\n";

$phone->applyDiscount(10.0);
echo "After 10% discount on phone:\n";
echo $phone->getSmartPhoneSummary() . "\n\n";

echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "SmartPhone instanceof ElectronicItem: " . ($phone instanceof ElectronicItem ? "Yes" : "No") . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class($laptop) . "\n";
