<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 4

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    // Abstract method for formatting the header
    abstract protected function formatHeader(array $columns): string;

    // Abstract method for formatting each row
    abstract protected function formatRow(array $row): string;

    // Abstract method for formatting the footer
    abstract protected function formatFooter(int $count): string;

    // Common export process
    final public function export(array $rows): string
    {
        $columns = empty($rows) ? [] : array_keys($rows[0]);

        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}