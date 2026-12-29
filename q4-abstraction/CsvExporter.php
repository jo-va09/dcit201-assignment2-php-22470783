<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 4

require_once "ReportExporter.php";

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "csv";
    }

    protected function formatHeader(array $columns): string
    {
        $output = "";

        $output .= $this->csvLine($columns);

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return $this->csvLine(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        return $this->csvLine([
            "Total Records",
            $count,
            $this->stamp($this->date)
        ]);
    }

    // Helper method to format CSV values safely
    private function csvLine(array $values): string
    {
        $escaped = array_map(
            fn($value) => '"' .
                str_replace('"', '""', (string)$value) . '"',
            $values
        );

        return implode(",", $escaped) . "\n";
    }
}