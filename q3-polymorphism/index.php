<?php
// Name: YOUR NAME | Student ID: YOUR ID | Question 3
declare(strict_types=1);

require_once __DIR__ . '/payments.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo "Total fees: GHS " . number_format($totalFees, 2) . "\n";

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}