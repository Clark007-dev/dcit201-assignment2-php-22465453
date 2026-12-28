<?php
// Name: Benn Clark Bentil | Student ID: 22465453 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map($this->escape(...), $row)) . "\n";
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    // Quote values that contain a comma, quote or line break
    private function escape(mixed $value): string
    {
        $value = (string) $value;
        if (preg_match('/[",\r\n]/', $value)) {
            return '"' . str_replace('"', '""', $value) . '"';
        }
        return $value;
    }
}
