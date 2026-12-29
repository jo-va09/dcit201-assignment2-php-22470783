<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 2
require_once "Product.php";

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        // Validate expiry date format
        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException(
                "Expiry date must use Y-m-d format."
            );
        }
        $this->expiryDate = $expiryDate;
    }

    // Check whether food has expired
    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    // Add expiry date to product summary
    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Expiry Date: " . $this->expiryDate;
    }
}

