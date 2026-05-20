<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $faculty = Faculty::create([
            'name' => 'Faculty of Mathematics and Digital Technologies',
            'code' => 'FMDT',
            'description' => 'Training specialists in software engineering, analytics, and applied mathematics.',
        ]);

        $softwareDepartment = Department::create([
            'faculty_id' => $faculty->id,
            'name' => 'Department of Software Systems',
            'code' => 'DSS',
        ]);

        $analyticsDepartment = Department::create([
            'faculty_id' => $faculty->id,
            'name' => 'Department of System Analysis',
            'code' => 'DSA',
        ]);

        $teachers = collect([
            ['department_id' => $softwareDepartment->id, 'name' => 'Olena Kovach', 'email' => 'olena.kovach@example.edu', 'position' => 'Associate Professor'],
            ['department_id' => $analyticsDepartment->id, 'name' => 'Andrii Melnyk', 'email' => 'andrii.melnyk@example.edu', 'position' => 'Senior Lecturer'],
        ])->map(fn (array $teacher) => Teacher::create($teacher));

        $courses = collect([
            ['department_id' => $softwareDepartment->id, 'teacher_id' => $teachers[0]->id, 'title' => 'Laravel Architecture', 'code' => 'SE-401', 'credits' => 5, 'semester' => 7, 'capacity' => 35],
            ['department_id' => $softwareDepartment->id, 'teacher_id' => $teachers[0]->id, 'title' => 'Web Engineering', 'code' => 'SE-302', 'credits' => 4, 'semester' => 5, 'capacity' => 30],
            ['department_id' => $analyticsDepartment->id, 'teacher_id' => $teachers[1]->id, 'title' => 'Optimization Methods', 'code' => 'SA-210', 'credits' => 4, 'semester' => 4, 'capacity' => 25],
        ])->map(fn (array $course) => Course::create($course));

        $students = collect([
            ['department_id' => $softwareDepartment->id, 'user_id' => $user->id, 'name' => 'Test User', 'email' => 'test@example.com', 'student_number' => 'ST-2026-001', 'year' => 4, 'grade_average' => 88.50],
            ['department_id' => $softwareDepartment->id, 'name' => 'Marta Shevchenko', 'email' => 'marta.shevchenko@example.edu', 'student_number' => 'ST-2026-002', 'year' => 3, 'grade_average' => 91.20],
            ['department_id' => $analyticsDepartment->id, 'name' => 'Ivan Horvat', 'email' => 'ivan.horvat@example.edu', 'student_number' => 'ST-2026-003', 'year' => 2, 'grade_average' => 76.40],
        ])->map(fn (array $student) => Student::create($student));

        $students[0]->courses()->attach($courses[0]->id, ['enrolled_at' => now()->subMonths(2), 'status' => 'active', 'attendance_percent' => 96, 'grade' => 92]);
        $students[0]->courses()->attach($courses[1]->id, ['enrolled_at' => now()->subMonths(2), 'status' => 'active', 'attendance_percent' => 91, 'grade' => 85]);
        $students[1]->courses()->attach($courses[0]->id, ['enrolled_at' => now()->subMonth(), 'status' => 'active', 'attendance_percent' => 98, 'grade' => 94]);
        $students[2]->courses()->attach($courses[2]->id, ['enrolled_at' => now()->subWeeks(3), 'status' => 'active', 'attendance_percent' => 80, 'grade' => 78]);
    }
}
