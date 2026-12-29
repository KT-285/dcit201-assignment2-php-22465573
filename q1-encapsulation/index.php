<?php
declare(strict_types=1);

// Name: Vern Arthur
// Student ID: 22465573
// Question 1: Encapsulation - Test

require_once 'StudentRecord.php';

$record = new StudentRecord("22465573", "Vern Arthur");
echo $record->getName() . " (" . $record->studentId . ")\n\n";

echo "Valid scores:\n";
echo "DCIT 201 (85): " . var_export($record->addScore("DCIT 201", 85), true) . "\n";
echo "DCIT 203 (72.5): " . var_export($record->addScore("DCIT 203", 72.5), true) . "\n";
echo "MATH 121 (58): " . var_export($record->addScore("MATH 121", 58), true) . "\n";

echo "\nRejected:\n";
echo "Score above 100: " . var_export($record->addScore("DCIT 205", 105), true) . "\n";
echo "Duplicate course: " . var_export($record->addScore("DCIT 201", 90), true) . "\n";
echo "Bad course code: " . var_export($record->addScore("dcit201", 70), true) . "\n";

echo "\nCourses: " . $record->getCourseCount() . "\n";
echo "Average: " . $record->getAverage() . "\n";

echo "\nGrades:\n";
echo "DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "DCIT 203: " . $record->getGrade("DCIT 203") . "\n";
echo "MATH 121: " . $record->getGrade("MATH 121") . "\n";
echo "DCIT 999: " . $record->getGrade("DCIT 999") . "\n";

echo "\nTry/catch tests:\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    echo $record->scores;
} catch (Error $e) {
    echo "Scores are private: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = "11111111";
} catch (Error $e) {
    echo "Student ID is readonly: " . $e->getMessage() . "\n";
}

try {
    new StudentRecord("123", "Bad Record");
} catch (InvalidArgumentException $e) {
    echo "Invalid ID rejected: " . $e->getMessage() . "\n";
}