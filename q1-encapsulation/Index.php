<?php
declare(strict_types=1);
// Name: Kingsley Bsaoah Sarpong | Student ID: 22470783 | Question 1
require_once "StudentRecord.php";

try {

    // Create student record
    $student = new StudentRecord("22470783", "Kingsley Basoah Sarpong");
echo "STUDENT ACADEMIC RECORD\n";
    echo "=======================\n";

    echo "Student ID: " . $student->studentId . "\n";
    echo "Student Name: " . $student->getName() . "\n\n";

    // Add valid scores
    echo "ADDING SCORES\n";

    var_dump($student->addScore("DCIT 201", 85));
    var_dump($student->addScore("DCIT 203", 76));
    var_dump($student->addScore("DCIT 205", 68));
 // Test invalid score
    echo "\nTesting score above 100:\n";
    var_dump($student->addScore("DCIT 207", 110));

    // Test duplicate course
    echo "\nTesting duplicate course:\n";
    var_dump($student->addScore("DCIT 201", 90));

    // Test badly formatted course code
    echo "\nTesting badly formatted course code:\n";
    var_dump($student->addScore("dcit201", 80));

    // Display scores
    echo "\nCOURSE RESULTS\n";

    echo "DCIT 201: " . $student->getScore("DCIT 201") . "\n";
    echo "DCIT 203: " . $student->getScore("DCIT 203") . "\n";
    echo "DCIT 205: " . $student->getScore("DCIT 205") . "\n";

    // Display grades
    echo "\nGRADES\n";

    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
    echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
    echo "DCIT 205: " . $student->getGrade("DCIT 205") . "\n";

    echo "Unadded course: " . $student->getGrade("DCIT 209") . "\n";

    // Average and course count
    echo "\nAVERAGE: " . $student->getAverage() . "\n";

    echo "Course Count: " . $student->getCourseCount() . "\n";

    // Test empty name
    echo "\nTESTING EMPTY NAME\n";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Rejected: " . $e->getMessage() . "\n";
    }

    // Test private scores
    echo "\nTESTING PRIVATE SCORES\n";

    try {
        print_r($student->scores);
    } catch (Error $e) {
        echo "Private scores cannot be accessed externally.\n";
    }

    // Test readonly student ID
    echo "\nTESTING READONLY STUDENT ID\n";

    try {
        $student->studentId = "12345678";
    } catch (Error $e) {
        echo "Student ID cannot be changed.\n";
    }

} catch (Throwable $e) {
    echo "Error: " . $e->getMessage();
}