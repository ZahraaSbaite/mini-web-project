<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class StudySession extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'study_sessions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'course_id',
        'teacher_id',
        'student_id',
        'date',
        'status', // 'pending', 'accepted', 'rejected', 'cancelled', 'expired'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the course for this session.
     */
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }

    /**
     * Get the teacher for this session.
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id', 'id');
    }

    /**
     * Get the student for this session.
     */
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'id');
    }

    /**
     * Scope a query to only include pending sessions.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include accepted sessions.
     */
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    /**
     * Scope a query to only include rejected sessions.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope a query to only include upcoming sessions.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('date', '>', now())
                     ->whereIn('status', ['pending', 'accepted']);
    }

    /**
     * Scope a query to only include past sessions.
     */
    public function scopePast($query)
    {
        return $query->where('date', '<', now());
    }

    /**
     * Check if the session is expired.
     */
    public function isExpired()
    {
        return $this->date < now() && $this->status !== 'cancelled';
    }

    /**
     * Check if the session can be updated.
     */
    public function canBeUpdated()
    {
        return in_array($this->status, ['pending', 'accepted']) && !$this->isExpired();
    }

    /**
     * Check if the session can be cancelled.
     */
    public function canBeCancelled()
    {
        return !$this->isExpired() && $this->status !== 'cancelled';
    }

    /**
     * Get the status badge color.
     */
    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'yellow',
            'accepted' => 'green',
            'rejected' => 'red',
            'cancelled' => 'gray',
            'expired' => 'gray',
        ];

        return $colors[$this->status] ?? 'gray';
    }

    /**
     * Auto-expire past sessions.
     * You can call this in a scheduled task or manually.
     */
    public static function expirePastSessions()
    {
        self::where('date', '<', now())
            ->whereIn('status', ['pending', 'accepted'])
            ->update(['status' => 'expired']);
    }
}