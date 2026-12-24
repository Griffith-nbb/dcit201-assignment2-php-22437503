<?php
// Name: Griffith Nana Baffour Berko
//  | Student ID: 22437503
// | Question 4
declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

// Save the output folder next to this file
chdir(__DIR__);

$rows = [
    ['id' => '10000001', 'name' => 'Ama Mensah', 'score' => 85],
    ['id' => '10000002', 'name' => 'Kofi Boateng', 'score' => 72],
    ['id' => '10000003', 'name' => 'Esi Owusu', 'score' => 64],
];

$today = date('Y-m-d');
$exporters = [
    new CsvExporter('Lab Scores', $today),
    new MarkdownExporter('Lab Scores', $today),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo "Saved: " . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Lab Scores', $today);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}