<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'assignment_id',
        'student_id',
        'content',
        'file_path',
        'score',
        'feedback',
        'status',
        'submitted_at',
        'graded_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'score' => 'integer',
        'submitted_at' => 'datetime',
        'graded_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the assignment that owns the submission.
     */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    /**
     * Get the student that owns the submission.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Check if the submission is graded.
     */
    public function isGraded(): bool
    {
        return $this->score !== null && $this->status === 'graded';
    }

    /**
     * Check if the submission is late.
     */
    public function isLate(): bool
    {
        return $this->submitted_at && $this->submitted_at > $this->assignment->due_date;
    }

    /**
     * Get the grade percentage.
     */
    public function getGradePercentageAttribute()
    {
        if ($this->score === null || $this->assignment->max_score === 0) {
            return 0;
        }
        
        return round(($this->score / $this->assignment->max_score) * 100, 2);
    }

    /**
     * Scope a query to only include graded submissions.
     */
    public function scopeGraded($query)
    {
        return $query->whereNotNull('score')->where('status', 'graded');
    }

    /**
     * Scope a query to only include ungraded submissions.
     */
    public function scopeUngraded($query)
    {
        return $query->whereNull('score')->where('status', 'submitted');
    }

    /**
     * Scope a query to only include late submissions.
     */
    public function scopeLate($query)
    {
        return $query->whereHas('assignment', function ($q) {
            $q->where('due_date', '<', now());
        })->where('submitted_at', '>', function ($q) {
            $q->select('due_date')
              ->from('assignments')
              ->whereColumn('assignments.id', 'submissions.assignment_id');
        });
    }

    /**
     * Scope a query to only include submissions for a specific assignment.
     */
    public function scopeForAssignment($query, $assignmentId)
    {
        return $query->where('assignment_id', $assignmentId);
    }

    /**
     * Scope a query to only include submissions for a specific student.
     */
    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }
}