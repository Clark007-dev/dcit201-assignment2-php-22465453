<?php
// Name: Benn Clark Bentil | Student ID: 22465453 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '10000002', 'Name' => 'Kofi Owusu', 'Score' => 72],
    ['Student ID' => '10000003', 'Name' => 'Esi Boateng', 'Score' => 64.5],
];

$title = 'DCIT 201 Lab Scores';
$date = '2026-12-28';

foreach ([new CsvExporter($title, $date), new MarkdownExporter($title, $date)] as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to: ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter($title, $date);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
