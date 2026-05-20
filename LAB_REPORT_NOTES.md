# Laboratory Work 3: Laravel Architecture

Variant: 4, University.

## Implemented Architecture

- Service Container / Contract: `App\Contracts\GradeCalculatorInterface`
- Services: `App\Services\GradeCalculator`, `App\Services\MockGradeCalculator`
- Service Provider: `App\Providers\GradeServiceProvider`
- Middleware: `App\Http\Middleware\EnsureEnrolled`, `App\Http\Middleware\LogRequestDuration`
- Job: `App\Jobs\GenerateTranscript`
- Event: `App\Events\StudentEnrolled`
- Listeners: `App\Listeners\LogEnrollment`, `App\Listeners\NotifyStudentEnrolled`
- Inertia pages: `Dashboard`, `students/Index`, `students/Create`, `students/Show`, `students/CourseAccess`

## Architecture Diagram

```mermaid
flowchart LR
  VuePages[VuePages_Inertia] --> WebRoutes[web_php_routes]
  WebRoutes --> Controllers[Controllers]
  Controllers --> GradeContract[GradeCalculatorInterface]
  GradeContract --> GradeService[GradeCalculator_or_MockGradeCalculator]
  Controllers --> MiddlewareBefore[EnsureEnrolled]
  Controllers --> EventDispatch[StudentEnrolled_dispatch]
  EventDispatch --> ListenerSync[LogEnrollment_sync]
  EventDispatch --> ListenerAsync[NotifyStudentEnrolled_async]
  ListenerAsync --> QueueDB[database_queue_jobs]
  Controllers --> JobDispatch[GenerateTranscript_dispatch]
  JobDispatch --> QueueDB
  QueueDB --> QueueWorker[queue_work]
  MiddlewareBefore --> MiddlewareAfter[LogRequestDuration]
```

## Verification Evidence

Frontend build:

```shell
npm run build
```

Laravel event discovery confirmed:

```shell
php artisan event:list
```

The output includes:

- `App\Events\StudentEnrolled`
- `App\Listeners\LogEnrollment@handle`
- `App\Listeners\NotifyStudentEnrolled@handle (ShouldQueue)`

Queue verification command used:

```shell
php artisan tinker --execute='use App\Events\StudentEnrolled; use App\Jobs\GenerateTranscript; use App\Models\Student; $student = Student::with("courses")->firstOrFail(); GenerateTranscript::dispatch($student)->onQueue("transcripts"); StudentEnrolled::dispatch($student, $student->courses->first()); echo "queued=".DB::table("jobs")->count().PHP_EOL;'
php artisan queue:work --queue=notifications,transcripts --stop-when-empty --tries=1
```

Queue worker output:

```text
queued=2
App\Listeners\NotifyStudentEnrolled RUNNING
App\Listeners\NotifyStudentEnrolled DONE
App\Jobs\GenerateTranscript RUNNING
App\Jobs\GenerateTranscript DONE
```

Log evidence in `storage/logs/laravel.log`:

```text
Student enrolled event handled synchronously
Queued enrollment notification sent
Transcript generated
```

Generated transcript file:

```text
storage/app/private/transcripts/ST-2026-001.txt
```

## Screenshot Checklist For Final PDF/DOCX

- Dashboard with university statistics.
- Students index with pagination and search.
- Create student form.
- Student details page with grade summary.
- Course access page where `EnsureEnrolled` allows the request.
- Middleware blocked scenario: open a course URL for a student who is not enrolled and capture the 403 page.
- Queue worker terminal output.
- `storage/logs/laravel.log` showing listener/job records.
- Contract implementation switch: change `GradeServiceProvider` from `GradeCalculator::class` to `MockGradeCalculator::class`, refresh a student details page, and capture changed grade summary.

## Demo Login

Seeded user:

```text
Email: test@example.com
Password: password
```
