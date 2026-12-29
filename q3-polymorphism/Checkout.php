<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 3

require_once "PaymentMethod.php";

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Payment Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

<?php

require_once "PaymentMethod.php";

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Payment Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}