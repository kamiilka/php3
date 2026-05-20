<?php

namespace App\Listeners;

use App\Events\StudentEnrolled;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class NotifyStudentEnrolled implements ShouldQueue
{
    public string $queue = 'notifications';

    public function handle(StudentEnrolled $event): void
    {
        Log::info('Queued enrollment notification sent', [
            'student_email' => $event->student->email,
            'course_code' => $event->course->code,
            'message' => "You have been enrolled in {$event->course->title}.",
        ]);
    }
}
