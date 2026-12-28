<?php
declare(strict_types=1);

// Name: Alexander Yaw Amofah
// Student ID: 22017281
// Question 1: Encapsulation (Test Program)

require_once __DIR__ . '/StudentRecord.php';

echo "=== Q1: Encapsulation (StudentRecord) ===\n";

$record = new StudentRecord("22017281", "Alexander Yaw Amofah");
echo "Student: " . $record->getName() . " (ID: " . $record->studentId . ")\n\n";

// Valid scores
echo "Adding DCIT 201 (85.5): " . ($record->addScore("DCIT 201", 85.5) ? "Added" : "Rejected") . "\n";
echo "Adding PHYS 345 (74.0): " . ($record->addScore("PHYS 345", 74.0) ? "Added" : "Rejected") . "\n";
echo "Adding MATH 223 (67.0): " . ($record->addScore("MATH 223", 67.0) ? "Added" : "Rejected") . "\n";

// Invalid / duplicate cases
echo "Adding score > 100 (DCIT 203, 105): " . ($record->addScore("DCIT 203", 105.0) ? "Added" : "Rejected") . "\n";
echo "Adding duplicate (DCIT 201, 90): " . ($record->addScore("DCIT 201", 90.0) ? "Added" : "Rejected") . "\n";
echo "Adding bad format (dcit201, 80): " . ($record->addScore("dcit201", 80.0) ? "Added" : "Rejected") . "\n\n";

// Summary and grades
echo "Course count: " . $record->getCourseCount() . "\n";
echo "Average score: " . $record->getAverage() . "\n";
echo "Grade for DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "Grade for PHYS 345: " . $record->getGrade("PHYS 345") . "\n";
echo "Grade for MATH 223: " . $record->getGrade("MATH 223") . "\n";
echo "Grade for STAT 111 (not added): " . $record->getGrade("STAT 111") . "\n\n";

// Try/catch tests
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    $scores = $record->scores;
} catch (Error $e) {
    echo "Direct \$scores access blocked: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = "99999999";
} catch (Error $e) {
    echo "Modifying readonly \$studentId blocked: " . $e->getMessage() . "\n";
}
