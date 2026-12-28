<?php
// Name: Benn Clark Bentil | Student ID: 22465453 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return 'Records: ' . $count . ' | ' . $this->stamp($this->date) . "\n";
    }

    // Same steps for every format, so subclasses cannot override this
    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('There are no rows to export');
        }

        $output = $this->formatHeader(array_keys($rows[array_key_first($rows)]));
        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }
        return $output . $this->formatFooter(count($rows));
    }
}
