<?php
declare(strict_types=1);

// Name: Alexander Yaw Amofah
// Student ID: 22017281
// Question 4: Abstraction (CsvExporter subclass)

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        if (count($columns) === 0) {
            return "# " . $this->title;
        }

        return implode(',', array_map(
            fn(string $col): string => $this->escapeCsvField($col),
            $columns
        ));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            fn(mixed $value): string => $this->escapeCsvField((string) $value),
            array_values($row)
        ));
    }

    protected function formatFooter(int $count): string
    {
        return "# " . parent::formatFooter($count);
    }

    private function escapeCsvField(string $value): string
    {
        $needsQuotes = str_contains($value, ',')
            || str_contains($value, '"')
            || str_contains($value, "\n")
            || str_contains($value, "\r");

        if (!$needsQuotes) {
            return $value;
        }

        return '"' . str_replace('"', '""', $value) . '"';
    }
}
