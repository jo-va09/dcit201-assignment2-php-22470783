<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 4

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "md";
    }

    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";

        $output .= "| " . implode(" | ", $columns) . " |\n";

        $output .= "|";

        foreach ($columns as $column) {
            $output .= " --- |";
        }

        $output .= "\n";

        return $output;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => str_replace(
                "|",
                "\\|",
                str_replace(
                    ["\r", "\n"],
                    " ",
                    (string)$value
                )
            ),
            array_values($row)
        );

        return "| " . implode(" | ", $values) . " |\n";
    }

    protected function formatFooter(int $count): string
    {
        return "\n**Total Records:** " . $count .
            "\n\n" . $this->stamp($this->date) . "\n";
    }
}