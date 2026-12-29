<?php
declare(strict_types=1);

// Name: Vern Arthur
// Student ID: 22465573
// Question 2: Inheritance - Test

require_once 'classes.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 15.50, "FD-002", "2026-12-01");
$charger = new ElectronicItem("Laptop Charger", 85.00, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 1800.00, "EL-002", 24, 128);

echo "Summaries:\n";
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $charger->getSummary() . "\n";
echo $phone->getSummary() . "\n";

$today = "2026-12-28";
echo "\nExpiry check (today is " . $today . "):\n";
echo "Rice expired? " . var_export($rice->isExpired($today), true) . "\n";
echo "Milk expired? " . var_export($milk->isExpired($today), true) . "\n";

echo "\nBefore discount: GHS " . number_format($phone->getPrice(), 2) . "\n";
$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . "\n";

echo "\nIs the SmartPhone a Product? " . var_export($phone instanceof Product, true) . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(get_parent_class($phone)) . "\n";