<?php
declare(strict_types=1);

// Name: Alexander Yaw Amofah
// Student ID: 22017281
// Question 4: Abstraction (Test Program)

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/JsonExporter.php';

function runExport(Exportable $exporter, array $rows): void
{
    echo "--- Export (." . $exporter->getFileExtension() . ") ---\n";
    echo $exporter->export($rows);
}

$rows = [
    ['name' => 'MTN MoMo', 'channel' => 'Mobile Money', 'amount' => 200.00],
    ['name' => 'GCB Bank', 'channel' => 'Transfer, instant', 'amount' => 450.50],
    ['name' => 'Visa "Campus"', 'channel' => 'Card', 'amount' => 120.00],
];

echo "=== Q4: Abstraction (Report Exporters) ===\n\n";

$csv = new CsvExporter("Campus Sales Report", "2026-12-28");
$json = new JsonExporter("Campus Sales Report", "2026-12-28");

runExport($csv, $rows);
echo "\n";
runExport($json, $rows);
echo "\n";

// Empty dataset check
$emptyCsv = new CsvExporter("Empty Sales Report", "2026-12-28");
runExport($emptyCsv, []);
