<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    protected $fillable = [
        'department_id',
        'user_id',
        'name',
        'email',
        'student_number',
        'year',
        'grade_average',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'grade_average' => 'decimal:2',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class)
            ->withPivot(['enrolled_at', 'status', 'attendance_percent', 'grade'])
            ->withTimestamps();
    }
}
