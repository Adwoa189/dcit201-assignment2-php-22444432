<?php
// Name: Agyei Christabel Adwoa | Student ID: 22444432 | Question 1
declare(strict_types=1);
require __DIR__ . '/StudentRecord.php';   // load the class

$s = new StudentRecord('12345678', 'Ama Mensah');

// var_dump prints bool(true) or bool(false)
var_dump($s->addScore('DCIT 201', 85));   // true
var_dump($s->addScore('MATH 223', 72));   // true
var_dump($s->addScore('DCIT 203', 101));  // false: above 100
var_dump($s->addScore('DCIT 201', 90));   // false: duplicate
var_dump($s->addScore('dcit201', 60));    // false: bad code

echo "Average: {$s->getAverage()}\n";
echo "Grade: {$s->getGrade('DCIT 201')}\n";
echo "Missing: {$s->getGrade('UGRC 110')}\n";

// try = attempt it, catch = handle the error
try { $s->setName('  '); }
catch (InvalidArgumentException $e) { echo $e->getMessage() . "\n"; }

try { print_r($s->scores); }              // private
catch (Error $e) { echo $e->getMessage() . "\n"; }

try { $s->studentId = '87654321'; }       // readonly
catch (Error $e) { echo $e->getMessage() . "\n"; }
echo "Score: {$s->getScore('DCIT 201')}\n";
echo "Courses: {$s->getCourseCount()}\n";
try { new StudentRecord('123', 'Kofi'); }   // ID too short
catch (InvalidArgumentException $e) { echo $e->getMessage() . "\n"; }