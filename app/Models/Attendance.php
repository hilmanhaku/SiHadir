<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'user_id', 'subject_id', 'attendance_date', 'status',
        'method', 'recorded_at', 'late_after', 'latitude', 'longitude',
        'location_accuracy', 'note', 'evidence_path',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'latitude' => 'float',
        'longitude' => 'float',
        'location_accuracy' => 'integer',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
