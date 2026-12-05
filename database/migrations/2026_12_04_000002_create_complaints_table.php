<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('complaints')) {
            Schema::create('complaints', function (Blueprint $table) {
                $table->id();
                $table->string('tracking_code', 40)->unique();
                $table->string('student_name');
                $table->string('registration_number', 60)->nullable();
                $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
                $table->string('email')->nullable();
                $table->string('phone', 50)->nullable();
                $table->string('category', 100)->default('Academic');
                $table->string('subject');
                $table->text('message');
                $table->enum('status', ['pending', 'in_review', 'resolved'])->default('pending');
                $table->text('admin_reply')->nullable();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
