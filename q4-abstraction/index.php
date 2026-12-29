<?php
// Name: Attigah Prince Yaw
// Student ID: 22482290
// Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['ID' => '22000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '22000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '22000003', 'Name' => 'Efua Asante', 'Score' => 64],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-27'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-27'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab_scores') . "\n\n";
}

try {
    new ReportExporter('Test', '2026-12-27');
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
