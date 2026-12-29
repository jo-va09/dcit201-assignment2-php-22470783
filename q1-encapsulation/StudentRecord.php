<?php
declare(strict_types=1);
// Name: Kingsley Basoah Sarpong | Student ID: 22470783 | Question 1
class StudentRecord
{
    // Private array for storing course scores
    private array $scores = [];

    // Constructor with property promotion
    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        // Check that student ID contains exactly 8 digits
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException(
                "Student ID must contain exactly 8 digits."
            );
        }

       $this->setName($name);
    }

    // Set student name
    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException(
                "Student name cannot be empty."
            );
        }

        $this->name = $name;
    }

    // Get student name
    public function getName(): string
    {
        return $this->name;
    }

    // Add a course score
    public function addScore(string $courseCode, float $score): bool
    {
        // Validate course code
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        // Validate score
        if ($score < 0 || $score > 100) {
            return false;
        }

        // Prevent duplicate courses
        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;

        return true;
    }

    // Get score for a particular course
    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }   
      // Get total number of courses
    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    // Calculate average score
    public function getAverage(): float
    {
        if (count($this->scores) === 0) {
            return 0.0;
        }

        return round(
            array_sum($this->scores) / count($this->scores),
            2
        );
    }

    // Determine course grade
    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return "N/A";
        }

        $score = $this->scores[$courseCode];

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F"
        };
    }
}