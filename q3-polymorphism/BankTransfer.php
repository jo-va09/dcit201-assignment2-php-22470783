<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 3
<?php

require_once "PaymentMethod.php";

class BankTransfer implements PaymentMethod
{
    private string $bankName;

    public function __construct(string $bankName)
    {
        if (trim($bankName) === '') {
            throw new InvalidArgumentException(
                "Bank name cannot be empty."
            );
        }

        $this->bankName = trim($bankName);
    }

    public function getName(): string
    {
        return $this->bankName . " Bank Transfer";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}