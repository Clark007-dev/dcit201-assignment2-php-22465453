# dcit201-assignment2-php-22465453

### Name: Benn Clark Bentil

### Student ID: 22465453

### Repository: https://github.com/Clark007-dev/dcit201-assignment2-php-22465453

## AI use:

I used claude to help me understand confusing concepts and to fix errors i kept getting in my code. I used claude for a draft of the README. I also asked claude to commit and push the q4-abstraction folder for me.

## QUESTION 1: ENCAPSULATION

### HOW TO RUN:

```
cd q1-encapsulation
php index.php
```

### OUTPUT:

```
22465453 - Benn Bentil
Average with no scores: 0
Add DCIT 201, 85: true
Add MATH 123, 72: true
Add CBAS 210, 64: true
Add DCIT 203, 105 (should fail): false
Add DCIT 205, -1 (should fail): false
Add DCIT 201 again (should fail): false
Add dcit201 (should fail): false
Courses: 3
DCIT 201 score: 85
Average: 73.67
DCIT 201 grade: A
MATH 123 grade: B
CBAS 210 grade: C
STAT 111 grade: N/A
Caught: Name cannot be empty
Caught: Student ID must be exactly 8 digits
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### PRIVATE AND READONLY:

private controls who can use a property: only code inside the class can read or change it. readonly controls how many times it can be set: once, and never again.
`$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` is private because every new score has to be checked by `addScore()`. It cannot be readonly, since scores are added after the record is created.

## QUESTION 2: INHERITANCE

### HOW TO RUN:

```
cd q2-inheritance
php index.php
```

### OUTPUT:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-08-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128GB
FD-001 expired: No
FD-002 expired: Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128GB
New price: GHS 1,800.00
Phone is a Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### $this->name and $this->sku:

$name is protected, so subclasses, including SmartPhone, can use it. $sku is private to Product, so SmartPhone has to call getSku() to get it.

### OVERRIDING getSku() IN FoodItem:

```
PHP Fatal error:  Cannot override final method Product::getSku() in C:\Users\HP X360 G7\OneDrive\Desktop\Java\learning.Java\dcit201-assignment2-php-22465453\q2-inheritance\FoodItem.php on line 24
Stack trace:
#0 C:\Users\HP X360 G7\OneDrive\Desktop\Java\learning.Java\dcit201-assignment2-php-22465453\q2-inheritance\index.php(5): require_once()
#1 {main}
```

getSku() is declared final in Product, so no subclass is allowed to override it. I removed the method after testing.

## QUESTION 3: POLYMORPHISM

### HOW TO RUN:

```
cd q3-polymorphism
php index.php
```

### OUTPUT:

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### HOW checkout() GIVES DIFFERENT RESULTS:

`checkout()` only knows it has a PaymentMethod. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the actual object, so each one answers differently.
To add a gift voucher, I would write a GiftVoucher class that implements PaymentMethod with its own `getName()` and `getFee()`, include its file and create an object of it. I would not need to change `checkout()`, the interface or the other payment classes.

## QUESTION 4: ABSTRACTION

### HOW TO RUN:

```
cd q4-abstraction
php index.php
```

### OUTPUT:

```
Student ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Owusu,72
10000003,Esi Boateng,64.5
Records: 3 | Generated on 2026-12-28

Saved to: C:\Users\HP X360 G7\OneDrive\Desktop\Java\learning.Java\dcit201-assignment2-php-22465453\q4-abstraction/output/lab-scores.csv

# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Owusu | 72 |
| 10000003 | Esi Boateng | 64.5 |

Records: 3 | Generated on 2026-12-28

Saved to: C:\Users\HP X360 G7\OneDrive\Desktop\Java\learning.Java\dcit201-assignment2-php-22465453\q4-abstraction/output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### FINAL AND ABSTRACT:

export() is final because every report must follow the same steps: header, rows, footer. formatHeader() and formatRow() are abstract because each format does these differently, so every subclass must write its own.

### INTERFACE, ABSTRACT CLASS AND TRAIT:

The interface Exportable says what an exporter can do, and saveReport() depends only on it. The abstract class ReportExporter holds the shared data and steps. The trait Timestampable is a reusable piece of code that can be added to any class, whether or not it is an exporter.
