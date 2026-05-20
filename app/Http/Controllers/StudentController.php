<?php

namespace App\Http\Controllers;

use App\Contracts\GradeCalculatorInterface;
use App\Jobs\GenerateTranscript;
use App\Models\Course;
use App\Models\Department;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudentController extends Controller
{
    public function __construct(private readonly GradeCalculatorInterface $grades) {}

    public function index(Request $request): Response
    {
        $search = $request->string('search')->toString();

        $students = Student::query()
            ->with('department.faculty')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('student_number', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('students/Index', [
            'students' => $students,
            'filters' => ['search' => $search],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('students/Create', [
            'departments' => Department::query()
                ->with('faculty')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'student_number' => ['required', 'string', 'max:50', 'unique:students,student_number'],
            'year' => ['required', 'integer', 'min:1', 'max:6'],
            'grade_average' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'active' => ['boolean'],
        ]);

        $student = Student::create([
            ...$validated,
            'active' => $request->boolean('active', true),
            'grade_average' => $validated['grade_average'] ?? 0,
        ]);

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student created successfully.');
    }

    public function show(Student $student): Response
    {
        $student->load(['department.faculty', 'courses.teacher']);
        $average = $this->grades->calculateAverage($student);

        return Inertia::render('students/Show', [
            'student' => $student,
            'availableCourses' => Course::query()
                ->whereDoesntHave('students', fn ($query) => $query->whereKey($student->id))
                ->orderBy('title')
                ->get(['id', 'title', 'code']),
            'gradeSummary' => [
                'average' => $average,
                'ects' => $this->grades->ectsForGrade($average),
                'status' => $this->grades->academicStatus($student),
            ],
        ]);
    }

    public function transcript(Student $student): RedirectResponse
    {
        GenerateTranscript::dispatch($student)
            ->delay(now()->addMinute())
            ->onQueue('transcripts');

        return back()->with('success', 'Transcript generation job was queued.');
    }
}
