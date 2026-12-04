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

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    /**
     * Map department codes to concise registration tags (e.g. CIT -> IT, CT -> CV, ET -> ET).
     */
    public static function departmentTag(Department $department): string
    {
        $code = strtoupper(trim((string) $department->code));

        return match ($code) {
            'CIT', 'IT' => 'IT',
            'CT', 'CV', 'CIVIL' => 'CV',
            'ET', 'EE', 'ELECTRICAL' => 'ET',
            default => strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code) ?: 'GEN'),
        };
    }

    /**
     * Generate unique department-based registration number like 2023-gpi-IT0001 or 2023-gpi-CV0001.
     */
    public static function generateRegistrationNumber(Department $department, ?string $admissionYear = null, ?string $session = null): string
    {
        $year = null;
        if (!empty($admissionYear) && preg_match('/\d{4}/', $admissionYear, $m)) {
            $year = $m[0];
        } elseif (!empty($session) && preg_match('/\d{4}/', $session, $m)) {
            $year = $m[0];
        }
        $year = $year ?: date('Y');

        $tag = static::departmentTag($department);
        $prefix = "{$year}-gpi-{$tag}";

        $existing = static::whereRaw('LOWER(registration_number) LIKE ?', [strtolower($prefix) . '%'])
            ->pluck('registration_number');

        $maxSeq = 0;
        foreach ($existing as $reg) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '(\d+)$/i', $reg, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxSeq) {
                    $maxSeq = $num;
                }
            }
        }

        $seq = $maxSeq + 1;
        do {
            $candidate = $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            $exists = static::whereRaw('LOWER(registration_number) = ?', [strtolower($candidate)])->exists();
            $seq++;
        } while ($exists);

        return $candidate;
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
