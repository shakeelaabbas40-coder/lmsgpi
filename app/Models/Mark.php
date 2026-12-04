<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'student_id',
        'subject_id',
        'total_marks',
        'obtained_marks',
        'grade',
        'remarks',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Compute standard DAE letter grade from obtained and total marks.
     */
    public static function calculateGrade(float $obtained, float $total): string
    {
        $pct = $total > 0 ? ($obtained / $total) * 100 : 0;

        return match (true) {
            $pct >= 85 => 'A+',
            $pct >= 75 => 'A',
            $pct >= 65 => 'B',
            $pct >= 55 => 'C',
            $pct >= 40 => 'D',
            default => 'F',
        };
    }
}
