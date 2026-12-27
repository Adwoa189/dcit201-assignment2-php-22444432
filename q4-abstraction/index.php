<?php
// Name: Agyei Christabel Adwoa | Student ID: 22444432 | Question 4
declare(strict_types=1);
require __DIR__ . '/Exporters.php';
chdir(__DIR__);                       // save "output" inside this folder

$rows = [
    ['ID' => '11111111', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '22222222', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '33333333', 'Name' => 'Esi Owusu', 'Score' => 64],
];
$date = date('Y-m-d');

foreach ([new CsvExporter('Lab Scores', $date), new MarkdownExporter('Lab Scores', $date)] as $x) {
    echo $x->export($rows) . "\n";
    echo 'Saved to ' . saveReport($x, $rows, 'lab-scores') . "\n\n";
}

try { new ReportExporter('Test', $date); }   // not allowed
catch (Error $e) { echo $e->getMessage() . "\n"; }