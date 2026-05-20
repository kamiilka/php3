<?php

namespace App\Http\Controllers;

use App\Events\StudentEnrolled;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CourseEnrollmentController extends Controller
{
    public function store(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
        ]);

        $course = Course::findOrFail($validated['course_id']);

        $student->courses()->syncWithoutDetaching([
            $course->id => [
                'enrolled_at' => now()->toDateString(),
                'status' => 'active',
                'attendance_percent' => 100,
            ],
        ]);

        StudentEnrolled::dispatch($student, $course);

        return back()->with('success', 'Student enrolled in course.');
    }

    public function show(Student $student, Course $course): Response
    {
        $student->load('department');
        $course->load('teacher', 'department');

        return Inertia::render('students/CourseAccess', [
            'student' => $student,
            'course' => $course,
            'enrollment' => $student->courses()
                ->whereKey($course->id)
                ->first()
                ?->pivot,
        ]);
    }
}
