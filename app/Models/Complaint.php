<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_code',
        'student_name',
        'registration_number',
        'department_id',
        'email',
        'phone',
        'category',
        'subject',
        'message',
        'status',
        'admin_reply',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public static function generateTrackingCode(): string
    {
        $year = date('Y');
        $prefix = "CMP-{$year}-";
        $seq = static::where('tracking_code', 'like', "{$prefix}%")->count() + 1;

        do {
            $code = $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            $exists = static::where('tracking_code', $code)->exists();
            $seq++;
        } while ($exists);

        return $code;
    }
}
