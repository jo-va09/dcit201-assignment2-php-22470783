<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 4

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

// Student records
$students = [
    [
        "Student ID" => "22470783",
        "Name" => "Kingsley Basoah",
        "Course" => "DCIT 201",
        "Score" => 85
    ],

    [
        "Student ID" => "22470784",
        "Name" => "John Mensah",
        "Course" => "DCIT 203",
        "Score" => 76
    ],

    [
        "Student ID" => "22470785",
        "Name" => "Mary Owusu",
        "Course" => "DCIT 205",
        "Score" => 68
    ]
];

// Create exporter objects
$csv = new CsvExporter(
    "Student Lab Scores",
    date("Y-m-d")
);

$markdown = new MarkdownExporter(
    "Student Lab Scores",
    date("2026-12-03")
);

// Export CSV
echo "CSV EXPORT\n";
echo "==========\n";

echo $csv->export($students);

$csvPath = saveReport(
    $csv,
    $students,
    "student_scores"
);

echo "\nCSV saved successfully!\n";
echo "File path: " . $csvPath . "\n\n";

// Export Markdown
echo "MARKDOWN EXPORT\n";
echo "===============\n";

echo $markdown->export($students);

$markdownPath = saveReport(
    $markdown,
    $students,
    "student_scores"
);

echo "\nMarkdown saved successfully!\n";
echo "File path: " . $markdownPath . "\n";

// Test abstract class
echo "\nABSTRACT CLASS TEST\n";

try {

    $test = new ReportExporter(
        "Test Report",
        date("Y-m-d")
    );

} catch (Error $e) {

    echo "ReportExporter cannot be instantiated.\n";
    echo "Reason: " . $e->getMessage() . "\n";
}
