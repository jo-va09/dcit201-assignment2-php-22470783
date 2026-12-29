<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 2
require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "<pre>";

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
    "2099-12-31"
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
