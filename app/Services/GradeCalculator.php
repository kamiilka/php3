<?php

namespace App\Services;

use App\Contracts\GradeCalculatorInterface;
use App\Models\Student;

class GradeCalculator implements GradeCalculatorInterface
{
    public function calculateAverage(Student $student): float
    {
        $grades = $student->courses()
            ->wherePivotNotNull('grade')
            ->pluck('course_student.grade');

        if ($grades->isEmpty()) {
            return (float) $student->grade_average;
        }

        return round((float) $grades->avg(), 2);
    }

    public function ectsForGrade(float $grade): string
    {
        return match (true) {
            $grade >= 90 => 'A',
            $grade >= 82 => 'B',
            $grade >= 74 => 'C',
            $grade >= 64 => 'D',
            $grade >= 60 => 'E',
            default => 'F',
        };
    }

    public function academicStatus(Student $student): string
    {
        if (! $student->active) {
            return 'Inactive';
        }

        $average = $this->calculateAverage($student);

        return match (true) {
            $average >= 90 => 'Excellent standing',
            $average >= 74 => 'Good standing',
            $average >= 60 => 'Satisfactory standing',
            default => 'Academic risk',
        };
    }
}
