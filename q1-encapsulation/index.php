<?php
// Name: Attigah Prince Yaw
// Student ID: 22482290
// Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22482290', '  Ama Mensah  ');
echo "Record: {$record->getName()} ({$record->studentId})\n";

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'added' : 'rejected') . "\n";
}

show('DCIT 201 = 85', $record->addScore('DCIT 201', 85));
show('DCIT 203 = 72', $record->addScore('DCIT 203', 72));
show('MATH 223 = 64.5', $record->addScore('MATH 223', 64.5));
show('DCIT 205 = 105 (above 100)', $record->addScore('DCIT 205', 105));
show('DCIT 201 again (duplicate)', $record->addScore('DCIT 201', 90));
show('dcit201 (bad format)', $record->addScore('dcit201', 50));

echo "Courses: {$record->getCourseCount()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";
echo "Average: {$record->getAverage()}\n";

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $record->scores['DCIT 201'] = 100;
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
