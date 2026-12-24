# DCIT 201 Assignment 2 - PHP

**Name:** Griffith Nana Baffour Berko

**Student ID:** 22437503

**Repository:** https://github.com/Griffith-nbb/dcit201-assignment2-php-22437503

## AI use
I used Claude to set up the tools and to explain concepts and error messages.


## Question 1: Encapsulation

### How to run
```
cd q1-encapsulation
php index.php
```

### Output
```
Record: 12345678, Ama Mensah
Average with no scores: 0
DCIT 201 (85): added
MATH 223 (72.5): added
STAT 221 (64): added
UGRC 210 (101): rejected
DCIT 201 (90): rejected
dcit201 (50): rejected
Courses: 3
DCIT 201 score: 85
Average: 73.83
DCIT 201 grade: A
MATH 223 grade: B
STAT 221 grade: C
DCIT 205 grade: N/A
Caught: Student ID must be exactly 8 digits
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### In your README
`private` controls who can access a property: only code inside the class. `readonly` controls changes: the property can be set once and never again.

`$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` is private but not readonly, because the class must keep adding to it, and outside code must go through `addScore()` so every score is checked.


## Question 2: Inheritance

### How to run
```
cd q2-inheritance
php index.php
```

### Output
```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50, expires 2026-01-15
Electric Kettle (EL-001) - GHS 150.00, warranty 12 months
Galaxy A15 (PH-001) - GHS 2,000.00, warranty 24 months, 128GB storage
Today: 2026-12-24
FD-001 is not expired
FD-002 is expired
After 10% discount: Galaxy A15 (PH-001) - GHS 1,800.00, warranty 24 months, 128GB storage
SmartPhone is a Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In your README
SmartPhone can use $this->name because it is protected, so subclasses can access it. $this->sku is private to Product, so SmartPhone cannot access it directly and must use getSku().

Error from overriding getSku() in FoodItem:
```
Fatal error: Cannot override final method Product::getSku() in C
```
This happens because getSku() is declared final in Product, so no subclass can override it.



## Question 3: Polymorphism

### How to run
```
cd q3-polymorphism
php index.php
```

### Output
```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### In your README
checkout() accepts any object that implements PaymentMethod. It calls getName() and getFee(), and PHP runs the version belonging to that object's class, so the result changes although checkout() does not.

To support a gift voucher, I would add a GiftVoucher class that implements PaymentMethod, with its own getName() and getFee(). I would then create a GiftVoucher object where it is needed. checkout(), the interface and the other payment classes would not change.


## Question 4: Abstraction

### How to run
```
cd q4-abstraction
php index.php
```

### Output
```
id,name,score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Esi Owusu,64
Records: 3. Generated on 2026-12-24

Saved: output/lab-scores.csv

# Lab Scores

| id | name | score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Owusu | 64 |

Records: 3. Generated on 2026-12-24

Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### In your README
export() is final because every report must follow the same steps: header, rows, footer. No subclass can change that order. formatHeader() and formatRow() are abstract because each format does them differently, so every subclass must write its own.

The Exportable interface says what an exporter must be able to do. The abstract class ReportExporter holds the shared data and export steps and cannot be instantiated. The Timestampable trait is reusable code for the stamp() method that any class can use.