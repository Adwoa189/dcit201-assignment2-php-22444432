<?php
// Name: Agyei Christabel Adwoa | Student ID: 22444432 | Question 3
declare(strict_types=1);

enum Network: string            // a fixed list of choices
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod         // every payment type must have these
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0\d{9}$/D', $phone)) {   // 0 then 9 digits
            throw new InvalidArgumentException('Phone must be 10 digits starting with 0.');
        }
    }
    public function getName(): string { return "{$this->network->value} Mobile Money"; }
    public function getFee(float $amount): float { return round($amount * 0.01, 2); }   // 1%
}

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber) {}
    public function getName(): string { return 'Card ending ' . substr($this->cardNumber, -4); } // last 4
    public function getFee(float $amount): float { return round($amount * 0.025, 2); }  // 2.5%
}

class CashPayment implements PaymentMethod
{
    public function getName(): string { return 'Cash'; }
    public function getFee(float $amount): float { return 0.0; }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}
    public function getName(): string { return "Bank Transfer ({$this->bankName})"; }
    public function getFee(float $amount): float { return 3.50; }
}

// works with any payment type, no "if" needed
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    return 'Amount: GHS ' . number_format($amount, 2)
        . " | {$method->getName()}"
        . ' | Fee: GHS ' . number_format($fee, 2)
        . ' | Total: GHS ' . number_format($amount + $fee, 2);
}