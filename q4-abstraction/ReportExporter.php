<?php
declare(strict_types=1);

// Name: Alexander Yaw Amofah
// Student ID: 22017281
// Question 4: Abstraction (ReportExporter abstract class)

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . " | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (count($rows) === 0) {
            return $this->formatHeader([]) . "\n" . $this->formatFooter(0) . "\n";
        }

        $columns = array_keys($rows[0]);
        $parts = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $parts[] = $this->formatRow($row);
        }

        $parts[] = $this->formatFooter(count($rows));

        return implode("\n", $parts) . "\n";
    }
}
