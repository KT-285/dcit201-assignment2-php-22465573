# dcit201-assignment2-php-22465573
# DCIT 201 Assignment 2 - Object-Oriented Programming Principles in PHP

**Name:** Vern Arthur
**Student ID:** 22465573
**Repository:** https://github.com/KT-285/dcit201-assignment2-php-22465573

## AI Tool Usage

I used Claude (Anthropic) during this assignment. It explained OOP concepts and error messages,I typed the code in, ran it, tested it and committed it myself. 

## How to Run Each Question

Run each one from inside its folder:

```
cd q1-encapsulation
php index.php
```
```
cd q2-inheritance
php index.php
```
```
cd q3-polymorphism
php index.php
```
```
cd q4-abstraction
php index.php
```

## Output of Each Question

### Question 1
```
Vern Arthur (22465573)

Valid scores:
DCIT 201 (85): true
DCIT 203 (72.5): true
MATH 121 (58): true

Rejected:
Score above 100: false
Duplicate course: false
Bad course code: false

Courses: 3
Average: 71.83

Grades:
DCIT 201: A
DCIT 203: B
MATH 121: D+
DCIT 999: N/A

Try/catch tests:
Empty name rejected: Name cannot be empty.
Scores are private: Cannot access private property StudentRecord::$scores
Student ID is readonly: Cannot modify readonly property StudentRecord::$studentId
Invalid ID rejected: Student ID must be exactly 8 digits.

```

### Question 2
```
Summaries:
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 15.50 - Expires: 2026-12-01
Laptop Charger (EL-001) - GHS 85.00 - Warranty: 12 months
Galaxy A15 (EL-002) - GHS 1,800.00 - Warranty: 24 months - Storage: 128GB

Expiry check (today is 2026-12-28):
Rice expired? false
Milk expired? true

Before discount: GHS 1,800.00
After 10% discount: Galaxy A15 (EL-002) - GHS 1,620.00 - Warranty: 24 months - Storage: 128GB

Is the SmartPhone a Product? true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

```

### Question 3
```
Checkout for GHS 200.00:
Amount: GHS 200.00 | Method: Mobile Money (MTN 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Invalid mobile money number:
Rejected: Phone number must be 10 digits starting with 0.

```

### Question 4
```
CSV export:
Student ID,Name,Course,Score
22465573,Vern Arthur,DCIT 201,85
22465574,Ama Mensah,DCIT 201,72
22465575,Kofi Boateng,DCIT 201,64
Total records: 3. Generated on 2026-12-28

Markdown export:
# DCIT 201 Lab Scores

| Student ID | Name | Course | Score |
| --- | --- | --- | --- |
| 22465573 | Vern Arthur | DCIT 201 | 85 |
| 22465574 | Ama Mensah | DCIT 201 | 72 |
| 22465575 | Kofi Boateng | DCIT 201 | 64 |

Total records: 3. Generated on 2026-12-28

Saved files:
output/lab-scores.csv
output/lab-scores.md

Trying to create an abstract class:
Error: Cannot instantiate abstract class ReportExporter

```

## Answers to the "In your README" Parts

### Question 1

`private` controls who can access a property: only code inside the class can read or change it. `readonly` controls whether a property can change after it is first set: it can be set once and then never changed. `$studentId` is public so anyone can read it, and readonly so nobody can change it after the record is created. `$scores` is private so outside code cannot read or edit the array directly. Scores can only be added through `addScore()`, which checks the course code, the score range and duplicates.

### Question 2

`SmartPhone` can use `$this->name` because `name` is `protected` in `Product`, so `Product` and all its subclasses can use it. `SmartPhone` cannot use `$this->sku` because `sku` is `private` in `Product`, so only code inside `Product` can touch it. `SmartPhone` has to call `getSku()` instead.

When I tried to override `getSku()` in `FoodItem`, PHP gave this error:

```
Fatal error: Cannot override final method Product::getSku() in C:\Users\HP\Desktop\dcit201-assignment2-php-22465573\q2-inheritance\classes.php on line 57
PS C:\Users\HP\Desktop\dcit201-assignment2-php-22465573\q2-inheritance>
```

`getSku()` is declared `final` in `Product`, and a `final` method cannot be overridden by any subclass. This makes sure the SKU is read the same way for every kind of product.

### Question 3

`checkout()` calls `$method->getName()` and `$method->getFee($amount)`, but it does not know which payment class it was given. PHP looks at the actual object at run time and runs that class's own version of the method. That is why `MobileMoney`, `CardPayment`, `CashPayment` and `BankTransfer` each give a different name and fee, even though the code in `checkout()` never changes.

To support a gift voucher, I would add one new class, `GiftVoucher`, that implements `PaymentMethod` with its own `getName()` and `getFee()`. I would not need to change `checkout()`, the `PaymentMethod` interface, or any of the existing payment classes.

### Question 4

`export()` is `final` because it fixes the steps and their order (header, then rows, then footer) for every exporter, and no subclass is allowed to change that. `formatHeader()` and `formatRow()` are abstract because they are the parts that differ between CSV and Markdown, so every subclass must write its own.

The interface `Exportable` is a contract. It lists what every exporter must be able to do (`export()` and `getFileExtension()`) and contains no code. The abstract class `ReportExporter` is a partly finished class. It holds the shared data (title and date) and the shared code (`export()` and `formatFooter()`), and leaves the formatting to its subclasses. The trait `Timestampable` is a piece of reusable code (`stamp()`) that a class adds with `use`. A class can extend only one parent, but it can use traits, so a trait is a good way to share a small piece of code.