<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('office')->nullable()->after('qualification');
            $table->text('bio')->nullable()->after('experience');
            $table->text('skills')->nullable()->after('bio');
            $table->text('projects')->nullable()->after('skills');
            $table->string('photo_path')->nullable()->after('github_url');
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn(['office', 'bio', 'skills', 'projects', 'photo_path']);
        });
    }
};
