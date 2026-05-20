<?php

namespace App\Services;

use App\Contracts\GradeCalculatorInterface;
use App\Models\Student;

class MockGradeCalculator implements GradeCalculatorInterface
{
    public function calculateAverage(Student $student): float
    {
        return 100.00;
    }

    public function ectsForGrade(float $grade): string
    {
        return 'A';
    }

    public function academicStatus(Student $student): string
    {
        return 'Mock excellent standing';
    }
}
