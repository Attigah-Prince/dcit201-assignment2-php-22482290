# DCIT 201 Assignment 2

Name: Attigah Prince  
Student ID: 22482290  
Repository: https://github.com/Attigah-Prince/dcit201-assignment2-php-22482290

## q1-encapsulation

Run (PHP 8.1 or later):

    cd q1-encapsulation
    php index.php

Output:

```
Record: Ama Mensah (22482290)
DCIT 201 = 85: added
DCIT 203 = 72: added
MATH 223 = 64.5: added
DCIT 205 = 105 (above 100): rejected
DCIT 201 again (duplicate): rejected
dcit201 (bad format): rejected
Courses: 3
DCIT 201 score: 85
Average: 73.83
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: C
Grade for STAT 111: N/A
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
Caught: Student ID must be exactly 8 digits
```

### Answers

private means only code inside the class can read or change a property. readonly means a property can be set once, inside the class, and never changed afterwards.

$studentId is public and readonly so other code can read the ID but nobody can change it. $scores is private because scores must still change, but only through addScore(), which checks them.

## q2-inheritance

Run (PHP 8.1 or later):

    cd q2-inheritance
    php index.php

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2,500.00 | Warranty: 24 months | Storage: 128GB
FD-001 expired on 2026-12-27? No
FD-002 expired on 2026-12-27? Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 2,250.00 | Warranty: 24 months | Storage: 128GB
Caught: Discount must be between 0 and 100
SmartPhone instanceof Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Answers

SmartPhone can use $this->name because name is protected, so subclasses can use it. sku is private, so only code written in Product can use it. SmartPhone gets the SKU through getSku().

Overriding getSku() in FoodItem gives:

```
PHP Fatal error:  Cannot override final method Product::getSku() in /tmp/p/FoodItem.php on line 27
```

getSku() is declared final in Product, so no subclass is allowed to override it.

## q3-polymorphism

Run (PHP 8.1 or later):

    cd q3-polymorphism
    php index.php

Output:

```
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### Answers

checkout() only calls getName() and getFee(), which every PaymentMethod must have. PHP runs the version belonging to the object that was passed in, so the result differs although checkout() never changes.

To add a gift voucher I would write a new class, for example GiftVoucher, that implements PaymentMethod with its own getName() and getFee(), then include it and create it where payments are made. checkout(), the interface and the other classes would not change.

## q4-abstraction

Run (PHP 8.1 or later):

    cd q4-abstraction
    php index.php

Output:

```
ID,Name,Score
22000001,Ama Mensah,85
22000002,Kofi Boateng,72
22000003,Efua Asante,64
Records: 3. Generated on 2026-12-27

Saved to output/lab_scores.csv

# DCIT 201 Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 22000001 | Ama Mensah | 85 |
| 22000002 | Kofi Boateng | 72 |
| 22000003 | Efua Asante | 64 |

Records: 3. Generated on 2026-12-27

Saved to output/lab_scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### Answers

export() is final because the steps (header, rows, footer) are the same for every format and a subclass must not change them. formatHeader() and formatRow() are abstract because every format does them differently, so each subclass must supply them.

The interface Exportable says what an exporter can do, so saveReport() can accept any exporter. The abstract class ReportExporter holds the shared data and steps. The trait Timestampable is a reusable piece of code, stamp(), that any class could include without inheriting from a particular parent.

## Errors and fixes

### Deliberate errors (practice exercise)

Claude put one error into a copy of each question, recorded what PHP did, and fixed it. These errors were planted on purpose. They were not in the original code.

**1. Q1, logic error: duplicate courses were accepted** (`StudentRecord.php`, `addScore`)

Planted: the `isset($this->scores[$courseCode])` check was removed. The second DCIT 201 score was "added", replaced 85 with 90, and the average became 75.5 instead of 73.83.

Fixed:

```php
if (!is_finite($score) || $score < 0 || $score > 100 || isset($this->scores[$courseCode])) {
    return false;
}
```

**2. Q2, run-time error: parent constructor not called** (`ElectronicItem.php`)

Planted: `parent::__construct($name, $price, $sku);` was removed.

```
PHP Fatal error:  Uncaught Error: Typed property Product::$name must not be accessed before initialization
```

Fixed:

```php
parent::__construct($name, $price, $sku);
```

**3. Q3, fatal error: interface method missing** (`CashPayment.php`)

Planted: `getFee()` was removed.

```
PHP Fatal error:  Class CashPayment contains 1 abstract method and must therefore be declared abstract or implement the remaining methods (PaymentMethod::getFee)
```

Fixed:

```php
public function getFee(float $amount): float
{
    return 0;
}
```

**4. Q4, fatal error: abstract method missing** (`CsvExporter.php`)

Planted: `formatRow()` was removed.

```
PHP Fatal error:  Class CsvExporter contains 1 abstract method and must therefore be declared abstract or implement the remaining methods (ReportExporter::formatRow)
```

Fixed:

```php
protected function formatRow(array $row): string
{
    return $this->joinCells($row);
}
```

### Real bugs found in the original code

**1. Q1 and Q2: `NAN` (not a number) got past the range checks.** `addScore('DCIT 201', NAN)` returned `true` and the average became `NAN`. `applyDiscount(NAN)` made the price `NAN`. Every comparison with `NAN` is false. Fixed by adding `!is_finite(...)` to both checks:

```php
if (!is_finite($percent) || $percent < 0 || $percent > 100) {
```

**2. Q4: some values broke the reports.** A name such as `Mensah, Ama` became two CSV columns, and `A | B` became two Markdown columns. Fixed with `joinCells()` in `CsvExporter`, which quotes such values:

```php
if (preg_match('/[",\r\n]/', $text)) {
    return '"' . str_replace('"', '""', $text) . '"';
}
```

and `tableLine()` in `MarkdownExporter`, which escapes `|` and replaces line breaks:

```php
str_replace(['|', "\r\n", "\r", "\n"], ['\|', ' ', ' ', ' '], (string) $cell)
```

**3. Q4: the output folder depended on where PHP was run.** Running `php q4-abstraction/index.php` from the project folder saved the files in the wrong `output` folder. Fixed in `saveReport.php`:

```php
file_put_contents(__DIR__ . '/' . $path, $e->export($rows));
```

**4. README:** the repository link still said `YOUR-USERNAME`.

## AI tool statement

