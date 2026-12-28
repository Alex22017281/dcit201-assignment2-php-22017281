<?php
declare(strict_types=1);

// Name: Alexander Yaw Amofah
// Student ID: 22017281
// Question 3: Polymorphism (Test Program)

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

echo "=== Q3: Polymorphism (Checkout Payment Methods) ===\n";

$amount = 200.00;
$methods = [
    new MobileMoney(Network::MTN, "0244123456"),
    new CardPayment("4111222233334444"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("\nTotal of all fees: GHS %.2f\n\n", $totalFees);

// Invalid mobile money number test
try {
    new MobileMoney(Network::Telecel, "244123456");
} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money rejected: " . $e->getMessage() . "\n";
}
