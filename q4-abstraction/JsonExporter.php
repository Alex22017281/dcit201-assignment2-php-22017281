<?php
declare(strict_types=1);

// Name: Alexander Yaw Amofah
// Student ID: 22017281
// Question 4: Abstraction (JsonExporter subclass)

require_once __DIR__ . '/ReportExporter.php';

class JsonExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'json';
    }

    protected function formatHeader(array $columns): string
    {
        return '';
    }

    protected function formatRow(array $row): string
    {
        return '';
    }

    protected function formatFooter(int $count): string
    {
        return '';
    }

    public function export(array $rows): string
    {
        $payload = [
            'title' => $this->title,
            'generatedOn' => $this->stamp($this->date),
            'count' => count($rows),
            'rows' => $rows,
        ];

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);

        return $json . "\n";
    }
}
