<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'parent_id',
        'department_id',
        'roll_number',
        'registration_number',
        'year',
        'session',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }

    /**
     * Calculate overall attendance percentage for this student
     */
    public function attendancePercentage(): float
    {
        $total = $this->attendances()->count();
        if ($total === 0) {
            return 100.0;
        }
        $present = $this->attendances()->whereIn('status', ['present', 'leave'])->count();
        return round(($present / $total) * 100, 1);
    }
}
