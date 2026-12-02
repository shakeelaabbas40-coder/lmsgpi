<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'year',
        'title',
        'content',
        'target_audience', // all, students, teachers, parents
        'published_date',
        'is_pinned',
    ];

    protected function casts(): array
    {
        return [
            'published_date' => 'date',
            'is_pinned' => 'boolean',
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
