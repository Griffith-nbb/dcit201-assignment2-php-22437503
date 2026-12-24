<?php
// Name:Griffith Nana Baffour Berko
// | Student ID: 22437503
// | Question 2
declare(strict_types=1);

require_once __DIR__ . '/classes.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2026-01-15');
$kettle = new ElectronicItem('Electric Kettle', 150.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000.00, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = date('Y-m-d');
echo "Today: $today\n";
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ($food->isExpired($today) ? " is expired\n" : " is not expired\n");
}

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . "\n";

echo "SmartPhone is a Product: " . ($phone instanceof Product ? "yes" : "no") . "\n";
$parent = get_parent_class($phone);
echo "Parent of SmartPhone: $parent\n";
echo "Parent of $parent: " . get_parent_class($parent) . "\n";
