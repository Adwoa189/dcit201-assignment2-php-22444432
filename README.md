# DCIT 201 Assignment 2

Name: Agyei Christabel Adwoa
Student ID: 22444432
Repository: https://github.com/Adwoa189/dcit201-assignment2-php-22444432

## How to run (from the top folder)
    php q1-encapsulation/index.php
    php q2-inheritance/index.php
    php q3-polymorphism/index.php
    php q4-abstraction/index.php

## Question 1
```
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Average: 78.5
Grade: A
Missing: N/A
Name cannot be empty.
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId
Score: 85
Courses: 2
Student ID must be exactly 8 digits.
```
private means only the class can access a property. readonly means it cannot change after it is set. $studentId is public so it can be read, and readonly so it cannot be changed. $scores is private because it changes, but only through addScore(), which checks it.

## Question 2
```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-12-31
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-01-15
Kettle (EL-001) - GHS 180.00, warranty 12 months
Galaxy A15 (PH-001) - GHS 2,000.00, warranty 24 months, 128GB
bool(false)
bool(true)
Galaxy A15 (PH-001) - GHS 1,800.00, warranty 24 months, 128GB
bool(true)
ElectronicItem
Product
```
$name is protected, so SmartPhone can use it. $sku is private to Product, so SmartPhone cannot.

Error when overriding getSku():
```
Fatal error: Cannot override final method Product::getSku() in C:\Users\Nelly\Desktop\q2-inheritance\Products.php on line 29
```
getSku() is final, so a child class cannot replace it.

## Question 3
```
Amount: GHS 200.00 | MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone must be 10 digits starting with 0.
```
checkout() calls getName() and getFee(), and each object runs its own version. For a gift voucher I would add a new class that implements PaymentMethod. checkout() and the other classes would not change.

## Question 4
```
ID,Name,Score
11111111,Ama Mensah,85
22222222,Kofi Boateng,72
33333333,Esi Owusu,64
Records: 3. Generated on 2026-12-27

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 11111111 | Ama Mensah | 85 |
| 22222222 | Kofi Boateng | 72 |
| 33333333 | Esi Owusu | 64 |

Records: 3. Generated on 2026-12-27

Saved to output/lab-scores.md

Cannot instantiate abstract class ReportExporter
```
export() is final so the order stays header, rows, footer. formatHeader() and formatRow() are abstract because each format differs. The interface says what an exporter can do, the abstract class holds the shared steps, and the trait provides the reusable timestamp.

## AI use
I used Claude (an AI tool) to guide me through setup, errors and GitHub. I created the files and ran the programs myself.
