<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherCertification extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'title',
        'issuing_organization',
        'issue_year',
        'credential_id',
        'certificate_file',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
