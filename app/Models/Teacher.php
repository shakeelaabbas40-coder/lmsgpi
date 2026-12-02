<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'employee_id',
        'designation',
        'qualification',
        'office',
        'specialization',
        'experience',
        'bio',
        'skills',
        'projects',
        'subjects_text',
        'schedule_text',
        'linkedin_url',
        'github_url',
        'photo_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'teacher_subject');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }

    public function certifications()
    {
        return $this->hasMany(TeacherCertification::class)->latest();
    }
}
