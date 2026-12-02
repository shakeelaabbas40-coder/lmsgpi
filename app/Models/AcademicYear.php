<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'name',
        'slug',
        'stage_label',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function subjects()
    {
        return Subject::where('department_id', $this->department_id)
            ->where('year', $this->name);
    }

    public function students()
    {
        return Student::where('department_id', $this->department_id)
            ->where('year', $this->name);
    }

    public function assignments()
    {
        return Assignment::where('department_id', $this->department_id)
            ->where('year', $this->name);
    }

    public function timetables()
    {
        return Timetable::where('department_id', $this->department_id)
            ->where('year', $this->name);
    }
}
