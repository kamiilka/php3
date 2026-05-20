<?php

namespace App\Jobs;

use App\Models\Student;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class GenerateTranscript implements ShouldQueue
{
    use Queueable;

    public function __construct(public Student $student) {}

    public function handle(): void
    {
        $this->student->load(['department.faculty', 'courses.teacher']);

        $lines = [
            'University transcript',
            'Student: '.$this->student->name,
            'Student number: '.$this->student->student_number,
            'Department: '.$this->student->department->name,
            'Generated at: '.now()->toDateTimeString(),
            '',
            'Courses:',
        ];

        foreach ($this->student->courses as $course) {
            $lines[] = sprintf(
                '- %s (%s), grade: %s, attendance: %s%%',
                $course->title,
                $course->code,
                $course->pivot->grade ?? 'not graded',
                $course->pivot->attendance_percent
            );
        }

        $path = 'transcripts/'.$this->student->student_number.'.txt';
        Storage::disk('local')->put($path, implode(PHP_EOL, $lines));

        Log::info('Transcript generated', [
            'student_id' => $this->student->id,
            'path' => $path,
        ]);
    }

    public function failed(Throwable $exception): void
    {
        Log::error('Transcript generation failed', [
            'student_id' => $this->student->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
