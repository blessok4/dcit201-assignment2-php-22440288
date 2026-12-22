# DCIT 201 Assignment 2 — PHP Object-Oriented Programming

**Name:** Okley Bless Odai<br>
**Student ID:** 22440288<br>
**Public repository:** https://github.com/blessok4/dcit201-assignment2-php-22440288

Each question is self-contained and can be run from the repository root with PHP 8.1 or later:

```text
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1 — Encapsulation

### Output

```text
Student: Okley Bless Odai (22440288)
Added DCIT 201 (82.5): yes
Added MATH 123 (74): yes
DCIT 201 score: 82.5
Rejected score above 100: yes
Rejected score below 0: yes
Rejected non-finite score: yes
Rejected duplicate course: yes
Rejected malformed course: yes
Course count: 2
Average: 78.25
Grades: DCIT 201 = A, MATH 123 = B, missing course = N/A
Empty name rejected: Name cannot be empty.
External score access rejected: Cannot access private property StudentRecord::$scores
Student ID change rejected: Cannot modify readonly property StudentRecord::$studentId
Invalid student ID rejected: Student ID must contain exactly 8 digits.
Average with no scores: 0.00
```

### Private and readonly

`private` controls visibility: only `StudentRecord` can read or change `$scores`. `readonly` allows a property to be initialized once and then prevents reassignment; it does not hide the property's value. `$studentId` is public and readonly so callers can inspect the permanent identifier, while `$scores` is private so all score changes must pass through validation in `addScore()`.

## Question 2 — Inheritance

### Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2026-12-01
Canned Beans (FD-002) - GHS 25.00 - Expires: 2027-05-01
Bluetooth Speaker (EL-001) - GHS 350.00 - Warranty: 12 months
Smartphone (EL-002) - GHS 2400.00 - Warranty: 24 months - Storage: 128 GB
Jasmine Rice expired: yes
Canned Beans expired: no
Phone after 10% discount: Smartphone (EL-002) - GHS 2160.00 - Warranty: 24 months - Storage: 128 GB
SmartPhone is a Product: yes
SmartPhone parent class: ElectronicItem
```

### Protected and private properties; final methods

`$name` is protected, so `SmartPhone` inherits it and can use it through the shared product summary. `$sku` is private to `Product`, so child classes cannot access it directly; `Product` exposes it through `getSku()`. `getSku()` and `getPrice()` are final, so subclasses inherit them without replacing them. The public `getSummary()` is also final as specified; its protected `getSummaryDetails()` hook lets subclasses append their details while preserving the common summary implementation. This resolves the conflicting instructions to make `getSummary()` final and also customize it in subclasses.

Attempting to override `getSku()` in a `FoodItem` subclass produces:

```text
Fatal error: Cannot override final method Product::getSku() in Command line code on line 1
```

PHP rejects the override because a final method cannot be replaced by a child class. `FoodItem` and other subclasses must inherit `getSku()` as implemented by `Product`.

## Question 3 — Polymorphism

### Output

```text
Mobile Money (MTN): GHS 200.00 + fee GHS 2.00 = GHS 202.00
Card ending 5678: GHS 200.00 + fee GHS 5.00 = GHS 205.00
Cash: GHS 200.00 + fee GHS 0.00 = GHS 200.00
Bank Transfer (Ghana Commercial Bank): GHS 200.00 + fee GHS 3.50 = GHS 203.50
Total fees: GHS 10.50
Invalid mobile money number rejected: Phone number must be 10 digits starting with 0.
```

### Adding another payment method

`checkout()` calls the `PaymentMethod` interface methods. Each object supplies its own name and fee, so the same checkout code produces the correct result for mobile money, card, cash, and bank transfer without identifying their concrete classes. To add a gift voucher, implement `PaymentMethod` and define its name and fee. The existing `checkout()` function and payment classes do not need to change.

## Question 4 — Abstraction

### Output

```text
CSV export:
Student,Score
Ama Mensah,82
Kojo Asare,74
2 records - Generated on 2026-12-22

MD export:
# Lab Scores
| Student | Score |
| --- | --- |
| Ama Mensah | 82 |
| Kojo Asare | 74 |
2 records - Generated on 2026-12-22
```

`Exportable` defines the common exporter contract. `ReportExporter` provides the shared export sequence and timestamp behavior, while each concrete exporter formats its header, rows, and extension for its output format.

## AI tool disclosure

I used Copilot AI assistance to help draft and review the PHP examples and this README. I ran each question from the command line and checked the PHP syntax.
