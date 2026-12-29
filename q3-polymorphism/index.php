<?php
declare(strict_types=1);

// Name: Vern Arthur
// Student ID: 22465573
// Question 3: Polymorphism - Test

require_once 'classes.php';

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$amount = 200.00;
$totalFees = 0.0;

echo "Checkout for GHS 200.00:\n";
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees = $totalFees + $method->getFee($amount);
}

echo "\nTotal of all fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\nInvalid mobile money number:\n";
try {
    $bad = new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}