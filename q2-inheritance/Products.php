<?php
// Name: Agyei Christabel Adwoa | Student ID: 22444432 | Question 2
declare(strict_types=1);

class Product                              // the parent
{
    public function __construct(
        protected string $name,            // children can use it
        protected float $price,
        private string $sku                // only Product can use it
    ) {}

    final public function getSku(): string { return $this->sku; } // final: can't be replaced
    public function getPrice(): float { return $this->price; }

    public function getSummary(): string
    {
        return "{$this->name} ({$this->sku}) - GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        $this->price -= $this->price * $percent / 100;   // subtract the discount
    }
}

class FoodItem extends Product             // extends = gets everything from Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        parent::__construct($name, $price, $sku);        // let the parent set these
    }

    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", expires {$this->expiryDate}";
    }
}

class ElectronicItem extends Product
{
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths)
    {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", warranty {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem    // child of a child
{
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGb)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", {$this->storageGb}GB";
    }
}