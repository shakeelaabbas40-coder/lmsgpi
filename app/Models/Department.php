<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'icon',
        'color_theme',
        'description',
        'duration_years',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    public function teachers()
    {
        return $this->hasMany(Teacher::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function academicYears()
    {
        return $this->hasMany(AcademicYear::class)->orderBy('sort_order');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }

    public function notices()
    {
        return $this->hasMany(Notice::class);
    }

    /**
     * Resolve Bootstrap color token cleanly for badges and buttons.
     */
    public function colorTheme(): string
    {
        if (!empty($this->color_theme)) {
            return $this->color_theme;
        }

        return match (strtoupper($this->code)) {
            'CIT' => 'primary',
            'ET' => 'warning',
            'CT' => 'success',
            default => 'primary',
        };
    }

    /**
     * Resolve Bootstrap Icon class for department cards.
     */
    public function iconClass(): string
    {
        if (!empty($this->icon)) {
            return $this->icon;
        }

        return match (strtoupper($this->code)) {
            'CIT' => 'bi-laptop',
            'ET' => 'bi-lightning-charge-fill',
            'CT' => 'bi-buildings-fill',
            default => 'bi-mortarboard-fill',
        };
    }

    /**
     * Resolve existing department hero image when available.
     */
    public function heroVisualPath(): string
    {
        return match (strtoupper($this->code)) {
            'CIT' => 'images/cit-hero-visual.png',
            'ET' => 'images/electrical-hero-visual.png',
            'CT' => 'images/civil-hero-visual.png',
            default => 'images/hero-campus.png',
        };
    }
}
