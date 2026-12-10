<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'subject_id', 'user_id', 'semester', 'academic_year',
        'daily_score', 'assignment_score', 'exam_score', 'final_score', 'predicate', 'notes',
    ];

    protected $casts = [
        'daily_score' => 'decimal:2',
        'assignment_score' => 'decimal:2',
        'exam_score' => 'decimal:2',
        'final_score' => 'decimal:2',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
