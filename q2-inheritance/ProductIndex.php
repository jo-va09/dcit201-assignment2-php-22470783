<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 2
require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2020-01-01"
);

$food2 = new FoodItem(
    "Milo 500g",
    45.00,
    "FD-002",
    "2026-12-03"
);
// Create an electronic item
$electronic = new ElectronicItem(
    "Wireless Headphones",
    250.00,
    "EL-001",
    12
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    3500.00,
    "SP-001",
    24,
    256
);
// Print product summaries
echo "CAMPUS SHOP PRODUCTS\n";
echo "====================\n\n";

echo "FOOD ITEMS\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";

echo "\nELECTRONIC ITEM\n";

echo $electronic->getSummary() . "\n";

echo "\nSMARTPHONE\n";

echo $phone->getSummary() . "\n";

// Check expiry dates
echo "\nEXPIRY CHECK\n";

$today = date('Y-m-d');

echo "Jasmine Rice expired: ";
echo $food1->isExpired($today) ? "Yes" : "No";

echo "\nMilo expired: ";
echo $food2->isExpired($today) ? "Yes" : "No";

// Apply discount to smartphone
echo "\n\nSMARTPHONE DISCOUNT\n";

echo "Original Price: GHS " .
    number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price after 10% discount: GHS " .
    number_format($phone->getPrice(), 2) . "\n";

echo "Updated Summary:\n";
echo $phone->getSummary() . "\n";
// Test inheritance
echo "\nINHERITANCE TEST\n";

echo "Is Smartphone a Product? ";

var_dump($phone instanceof Product);

echo "Is Smartphone an ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "Parent class of Smartphone: ";
echo get_parent_class($phone) . "\n";

echo "Parent class of ElectronicItem: ";
echo get_parent_class(ElectronicItem::class) . "\n";
