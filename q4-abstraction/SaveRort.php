<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 4

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $outputFolder = __DIR__ . "/output";

    // Create output folder if it does not exist
    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    // Build filename
    $filename = $basename . "." . $e->getFileExtension();

    $filepath = $outputFolder . "/" . $filename;

    // Generate report content
    $content = $e->export($rows);

    // Save report
    if (file_put_contents($filepath, $content) === false) {
        throw new RuntimeException("Unable to save report.");
    }

    return $filepath;
}