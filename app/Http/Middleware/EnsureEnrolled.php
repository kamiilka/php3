<?php

namespace App\Http\Middleware;

use App\Models\Course;
use App\Models\Student;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEnrolled
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $student = $request->route('student');
        $course = $request->route('course');

        if (! $student instanceof Student || ! $course instanceof Course) {
            abort(404);
        }

        $isEnrolled = $student->courses()
            ->whereKey($course->id)
            ->wherePivot('status', 'active')
            ->exists();

        if (! $isEnrolled) {
            abort(403, 'Student is not enrolled in this course.');
        }

        return $next($request);
    }
}
