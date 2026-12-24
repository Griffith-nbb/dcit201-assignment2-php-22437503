<?php
// Name: Griffith Nana Baffour Berko
//  | Student ID: 22437503
//  | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Record: {$record->studentId}, {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n";

$tests = [
    ['DCIT 201', 85],
    ['MATH 223', 72.5],
    ['STAT 221', 64],
    ['UGRC 210', 101],   // above 100
    ['DCIT 201', 90],    // duplicate
    ['dcit201', 50],     // bad format
];

foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

echo "Courses: {$record->getCourseCount()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";
echo "Average: {$record->getAverage()}\n";

foreach (['DCIT 201', 'MATH 223', 'STAT 221', 'DCIT 205'] as $code) {
    echo "$code grade: {$record->getGrade($code)}\n";
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}