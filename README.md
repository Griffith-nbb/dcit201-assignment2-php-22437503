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
