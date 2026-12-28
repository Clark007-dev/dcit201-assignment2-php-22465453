<?php
// Name: Benn Clark Bentil | Student ID: 22465453 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'true' : 'false') . PHP_EOL;
}

$record = new StudentRecord('22465453', '  Benn Bentil  ');
echo $record->studentId . ' - ' . $record->getName() . PHP_EOL;
echo 'Average with no scores: ' . $record->getAverage() . PHP_EOL;

show('Add DCIT 201, 85', $record->addScore('DCIT 201', 85));
show('Add MATH 123, 72', $record->addScore('MATH 123', 72));
show('Add CBAS 210, 64', $record->addScore('CBAS 210', 64));
show('Add DCIT 203, 105 (should fail)', $record->addScore('DCIT 203', 105));
show('Add DCIT 205, -1 (should fail)', $record->addScore('DCIT 205', -1));
show('Add DCIT 201 again (should fail)', $record->addScore('DCIT 201', 90));
show('Add dcit201 (should fail)', $record->addScore('dcit201', 60));

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'DCIT 201 score: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;

foreach (['DCIT 201', 'MATH 123', 'CBAS 210', 'STAT 111'] as $code) {
    echo $code . ' grade: ' . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('123', 'Test');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
