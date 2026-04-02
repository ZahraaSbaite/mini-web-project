<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $table = 'courses';

    protected $fillable = [
        'name',
        'description',
        'category',
        'teacher_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id', 'id');
    }

    public function studySessions()
    {
        return $this->hasMany(StudySession::class, 'course_id', 'id');
    }

    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeMajor($query)
    {
        return $query->where('category', 'major');
    }

    public function scopeRemedial($query)
    {
        return $query->where('category', 'remedial');
    }

    public function getCategoryNameAttribute()
    {
        $categories = [
            'major' => 'Major Courses',
            'remedial' => 'Remedial Courses',
            'english' => 'English Courses',
            'arabic' => 'Arabic Courses',
        ];

        return $categories[$this->category] ?? ucfirst($this->category);
    }
}
