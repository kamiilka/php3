<?php

namespace App\Contracts;

use App\Models\Student;

interface GradeCalculatorInterface
{
    public function calculateAverage(Student $student): float;

    public function ectsForGrade(float $grade): string;

    public function academicStatus(Student $student): string;
}
