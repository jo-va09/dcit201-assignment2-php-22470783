<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 3

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "checkout.php";

echo "CAMPUS SHOP CHECKOUT SYSTEM\n";
echo "===========================\n\n";

// Create payment objects
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),

    new CardPayment("1234567890123456"),

    new CashPayment(),

    new BankTransfer("GCB Bank")
];

// Payment amount
$amount = 200.00;

// Store total fees
$totalFees = 0;

// Process each payment method
foreach ($payments as $payment) {

    echo checkout($payment, $amount) . "\n";

    $totalFees += $payment->getFee($amount);
}

// Display total fees
echo "\nTOTAL TRANSACTION FEES\n";

echo "GHS " . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\nINVALID MOBILE MONEY TEST\n";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "123456"
    );

    echo checkout($invalidPayment, $amount);

} catch (InvalidArgumentException $e) {

    echo "Rejected: " . $e->getMessage() . "\n";
}