<?php

namespace App\Listeners;

use App\Events\StudentEnrolled;
use Illuminate\Support\Facades\Log;

class LogEnrollment
{
    public function handle(StudentEnrolled $event): void
    {
        Log::info('Student enrolled event handled synchronously', [
            'student_id' => $event->student->id,
            'student' => $event->student->name,
            'course_id' => $event->course->id,
            'course' => $event->course->title,
        ]);
    }
}
