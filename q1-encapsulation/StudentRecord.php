<?php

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

        