<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add UI metadata columns to departments without affecting existing rows
        Schema::table('departments', function (Blueprint $table) {
            if (!Schema::hasColumn('departments', 'icon')) {
                $table->string('icon')->default('bi-building-fill')->after('code');
            }
            if (!Schema::hasColumn('departments', 'color_theme')) {
                $table->string('color_theme')->default('primary')->after('icon');
            }
            if (!Schema::hasColumn('departments', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('duration_years');
            }
        });

        // 2. Scope notices optionally by department & academic year
        Schema::table('notices', function (Blueprint $table) {
            if (!Schema::hasColumn('notices', 'department_id')) {
                $table->foreignId('department_id')->nullable()->after('user_id')->constrained('departments')->nullOnDelete();
            }
            if (!Schema::hasColumn('notices', 'year')) {
                $table->string('year')->nullable()->after('department_id');
            }
        });

        // 3. Academic Years table per department (1st Year, 2nd Year, 3rd Year, or Admin-added years)
        if (!Schema::hasTable('academic_years')) {
            Schema::create('academic_years', function (Blueprint $table) {
                $table->id();
                $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
                $table->string('name'); // e.g., "1st Year", "2nd Year", "3rd Year"
                $table->string('slug'); // e.g., "1st-year", "2nd-year", "3rd-year"
                $table->string('stage_label')->nullable(); // e.g., "First Year DAE"
                $table->text('description')->nullable();
                $table->unsignedInteger('sort_order')->default(1);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique(['department_id', 'slug']);
            });
        }

        // 4. Department & Year Scoped Assignments
        if (!Schema::hasTable('assignments')) {
            Schema::create('assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
                $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
                $table->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
                $table->string('year'); // "1st Year", "2nd Year", "3rd Year"
                $table->string('title');
                $table->text('description')->nullable();
                $table->date('due_date')->nullable();
                $table->unsignedInteger('total_marks')->default(20);
                $table->enum('status', ['active', 'closed'])->default('active');
                $table->timestamps();
            });
        }

        // 5. Department & Year Scoped Class Timetables
        if (!Schema::hasTable('timetables')) {
            Schema::create('timetables', function (Blueprint $table) {
                $table->id();
                $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
                $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
                $table->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
                $table->string('year'); // "1st Year", "2nd Year", "3rd Year"
                $table->string('day_of_week'); // Monday .. Saturday
                $table->unsignedInteger('period_number'); // 1 .. 6
                $table->string('start_time'); // e.g. "09:20 AM"
                $table->string('end_time'); // e.g. "10:05 AM"
                $table->string('room')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('timetables');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('academic_years');

        Schema::table('notices', function (Blueprint $table) {
            if (Schema::hasColumn('notices', 'department_id')) {
                $table->dropConstrainedForeignId('department_id');
            }
            if (Schema::hasColumn('notices', 'year')) {
                $table->dropColumn('year');
            }
        });

        Schema::table('departments', function (Blueprint $table) {
            $cols = array_filter(['icon', 'color_theme', 'is_active'], fn ($col) => Schema::hasColumn('departments', $col));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
