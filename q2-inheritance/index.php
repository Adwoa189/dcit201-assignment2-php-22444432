<?php
// Name: Agyei Christabel Adwoa | Student ID: 22444432 | Question 2
declare(strict_types=1);
require __DIR__ . '/Products.php';

$rice   = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-12-31');
$milk   = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-01-15');
$kettle = new ElectronicItem('Kettle', 180, 'EL-001', 12);
$phone  = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $p) {   // one at a time
    echo $p->getSummary() . "\n";
}

var_dump($rice->isExpired(date('Y-m-d')));   // false
var_dump($milk->isExpired(date('Y-m-d')));   // true

$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

var_dump($phone instanceof Product);         // true
echo get_parent_class($phone) . "\n";                   // ElectronicItem
echo get_parent_class(get_parent_class($phone)) . "\n"; // Product