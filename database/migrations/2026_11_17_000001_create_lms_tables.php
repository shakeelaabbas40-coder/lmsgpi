<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add Role and extra fields to users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('student')->after('email'); // admin, teacher, student, parent
            $table->string('phone')->nullable()->after('role');
            $table->string('status')->default('active')->after('phone');
        });

        // 2. Departments Table (CIT, Electrical, Civil)
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. Computer Information Technology (CIT)
            $table->string('code')->unique(); // CIT, ET, CT
            $table->text('description')->nullable();
            $table->integer('duration_years')->default(3);
            $table->timestamps();
        });

        // 3. Subjects / Courses Table
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');
            $table->string('code'); // e.g. CIT-314
            $table->string('name'); // e.g. Web Development with PHP & Laravel
            $table->enum('year', ['1st Year', '2nd Year', '3rd Year'])->default('1st Year');
            $table->integer('credit_hours')->default(3);
            $table->integer('theory_marks')->default(50);
            $table->integer('practical_marks')->default(50);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 4. Teachers Table
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('department_id')->nullable()->constrained('departments')->onDelete('set null');
            $table->string('employee_id')->unique();
            $table->string('designation')->default('Instructor');
            $table->string('qualification')->nullable();
            $table->timestamps();
        });

        // 5. Students Table
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');
            $table->string('roll_number'); // e.g. 03
            $table->string('registration_number')->unique(); // e.g. GPI-CIT-2024-003
            $table->enum('year', ['1st Year', '2nd Year', '3rd Year'])->default('1st Year');
            $table->string('session')->default('2024-2026');
            $table->timestamps();
        });

        // 6. Teacher - Subject Assignment Pivot Table
        Schema::create('teacher_subject', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->timestamps();
        });

        // 7. Attendance Table
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->onDelete('set null');
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'leave'])->default('present');
            $table->string('remarks')->nullable();
            $table->timestamps();
        });

        // 8. Examinations Table
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // e.g. Mid Term Exam 2026, Annual DAE Examination
            $table->string('term'); // Mid Term, Final Exam, Assessment
            $table->enum('year', ['1st Year', '2nd Year', '3rd Year'])->default('3rd Year');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        // 9. Marks / Results Table
        Schema::create('marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->decimal('total_marks', 5, 2)->default(100.00);
            $table->decimal('obtained_marks', 5, 2)->default(0.00);
            $table->string('grade', 5)->nullable();
            $table->string('remarks')->nullable();
            $table->timestamps();
        });

        // 10. Notices Table
        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('content');
            $table->enum('target_audience', ['all', 'students', 'teachers', 'parents'])->default('all');
            $table->date('published_date');
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notices');
        Schema::dropIfExists('marks');
        Schema::dropIfExists('exams');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('teacher_subject');
        Schema::dropIfExists('students');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('departments');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'status']);
        });
    }
};
