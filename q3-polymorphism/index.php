<?php
// Name: Agyei Christabel Adwoa | Student ID: 22444432 | Question 3
declare(strict_types=1);
require __DIR__ . '/Payments.php';

$methods = [                              // a list of payment objects
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;
foreach ($methods as $m) {
    echo checkout($m, 200) . "\n";
    $totalFees += $m->getFee(200);        // add up the fees
}
echo 'Total fees: GHS ' . number_format($totalFees, 2) . "\n";

try {
    new MobileMoney(Network::Telecel, '12345');   // bad number
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}