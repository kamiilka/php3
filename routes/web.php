<?php

use App\Http\Controllers\CourseEnrollmentController;
use App\Http\Controllers\StudentController;
use App\Models\Course;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard', [
        'stats' => [
            'faculties' => Faculty::count(),
            'departments' => Department::count(),
            'teachers' => Teacher::count(),
            'courses' => Course::count(),
            'students' => Student::count(),
        ],
        'recentStudents' => Student::with('department')->latest()->take(5)->get(),
        'popularCourses' => Course::withCount('students')->orderByDesc('students_count')->take(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified', 'request.duration'])->group(function () {
    Route::get('students', [StudentController::class, 'index'])->name('students.index');
    Route::get('students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('students', [StudentController::class, 'store'])->name('students.store');
    Route::get('students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::post('students/{student}/transcript', [StudentController::class, 'transcript'])->name('students.transcript');
    Route::post('students/{student}/courses', [CourseEnrollmentController::class, 'store'])->name('students.courses.store');

    Route::middleware('enrolled')->group(function () {
        Route::get('students/{student}/courses/{course}', [CourseEnrollmentController::class, 'show'])->name('students.courses.show');
    });
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
