<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 3
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}